<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Upcoming Tasks - TaskTrack</title>
    <link rel="stylesheet" href="CSS//Upcoming.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/121c061837.js" crossorigin="anonymous"></script>
</head>
<body>
<!-- Navbar section -->
<nav class="navbar">
    <div class="navbar__container">
        <a href="homePage.php" id="navbar__logo"><i class="fa-solid fa-calendar-days"></i> TaskTrack</a>
        <div class="navbar__toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
        <ul class="navbar__menu">
            <li class="navbar__item">
                <a href="calendarPage.php" class="navbar__links">
                    Calendar
                </a>
            </li>
            <li class="navbar__item">
                <a href="upcoming.php" class="navbar__links">
                    Upcoming Tasks
                </a>
            </li>
            <li class="navbar__item">
                <a href="add.php" class="navbar__links">
                    Add Tasks
                </a>
            </li>
            <li class="navbar__item">
                <a href="results.php" class="navbar__links">
                    Recent Results
                </a>
            </li>
            <li class="navbar__item">
                <a href="notifications.php" class="navbar__links">
                Completed Tasks
                </a>
            </li>
            <li class="navbar__btn">
                <a href="loginPage.php" class="button">
                    Log OUT!
                </a>
            </li>
        </ul> 
    </div>
</nav>

<!-- Main Section -->
<div class="main">
    <div class="main__container">
        <div class="main__content">
            <div class="main__php">
            <?php
            session_start(); // Start the session to manage user login state
            if(!isset($_SESSION['user_id'])) { // Check if user is not logged in
                $_SESSION['error'] = "Not Logged in"; // Set error message
                header('Location:../loginPage.php'); // Redirect to login page
                exit(); // Stop further script execution
            }

            // Database connection configuration
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "tracktrack_account_info";

            // Establish database connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check for connection errors
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Function to validate input data
            function validateInput($conn, $data) {
                $data = trim($data); // Remove whitespace from the beginning and end of a string
                $data = stripslashes($data); // Un-quotes a quoted string
                $data = htmlspecialchars($data); // Convert special characters to HTML entities
                return $data;
            }

            // Get the current date and time
            $currentDateTime = date('Y-m-d H:i:s');

            // gets distinct subjects from the tasks table
            $subjectSql = "SELECT DISTINCT subject_name FROM tasks";
            $subjectResult = $conn->query($subjectSql);
            $subjects = [];

            // gets and stores subjects into the subjects array, works like an array_push
            if ($subjectResult->num_rows > 0) {
                while ($row = $subjectResult->fetch_assoc()) {
                    $subjects[] = $row['subject_name'];
                }
            }

            // Get the selected subject from the GET request, if any
            $selectedSubject = isset($_GET['subject']) ? $_GET['subject'] : '';

            // Prepare the SQL query to fetch tasks with future due dates
            $sql = "SELECT id, subject_name, task_name, comments, due_date, user_id FROM tasks WHERE due_date < ? AND user_id = ?";
            
            // Add condition to filter by selected subject if posible
            if ($selectedSubject != '') {
                $sql .= " AND subject_name = ?";
            }
            $sql .= " ORDER BY due_date ASC";

            // Use prepared statements to prevent SQL injection
            $stmt = $conn->prepare($sql);
            if ($selectedSubject != '') {
                $stmt->bind_param("ssi", $currentDateTime, $_SESSION['user_id'], $selectedSubject);//replaces '?' with the varibles respectivily
            } else {
                $stmt->bind_param("si", $currentDateTime, $_SESSION['user_id']);
            }

            // runs the query
            $stmt->execute();
            $result = $stmt->get_result();

            // Store received tasks in an array
            $tasks = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $tasks[] = $row;
                }
            }

            // Close the statement and connection
            $stmt->close();
            $conn->close();
            ?>
                
            </div>
            <a href="deleteTask.php" class="delete_button">
                    Delete Task
                </a>
            <div class="main_table">
                <h1>Recently Finished Tasks</h1>
                <!-- Form to filter tasks by subject -->
                <form method="GET" action="">
                    <label for="subject">Filter by subject:</label>
                    <select name="subject" id="subject">
                        <option value="">All Subjects</option>
                        <?php foreach ($subjects as $subject): ?> <!-- for each subject do this -->
                            <option value="<?php echo htmlspecialchars($subject); ?>" 
                            <?php if ($subject == $selectedSubject) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($subject); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Filter</button>
                </form>
                <table class="task-list">
                    <thead>
                        <tr>
                            <!-- title for each colomn -->
                            <th>Id</th>
                            <th>Subject</th>
                            <th>Task Name</th>
                            <th>Comments</th>
                            <th>Due Date</th>

                        </tr>
                    </thead>
                    <tbody>
                        <!-- Normal foreach loop that outputs all needed detail in a table format, using the rows inputted into tasks associative array  -->
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td><?php echo validateInput($conn,$task['id']); ?></td> 
                                <td><?php echo validateInput($conn,$task['subject_name']); ?></td>
                                <td><?php echo validateInput($conn,$task['task_name']); ?></td>
                                <td><?php echo validateInput($conn,$task['comments']); ?></td>
                                <td><?php echo validateInput($conn,$task['due_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                </table>
                <!-- Message if no tasks are found -->
                <div class="php"><?php if (empty($tasks)) {echo '<br>'."NO TASKS FOUND";} ?></div>
            </div>
        </div>
    </div>
</div>
<!-- Link to external JavaScript file for interactive features -->
<script src="js//app.js"></script>
</body>
</html>
