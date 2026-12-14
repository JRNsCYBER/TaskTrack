<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Recent Results - TaskTrack</title>
    <link rel="stylesheet" href="CSS//results.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/121c061837.js" crossorigin="anonymous"></script>
</head>
<body>
<!-- Navbar section: Provides navigation links to other pages -->
<nav class="navbar">
    <div class="navbar__container">
        <!-- Logo and Home Link -->
        <a href="homePage.php" id="navbar__logo"><i class="fa-solid fa-calendar-days"></i> TaskTrack</a>
        <!-- Mobile menu toggle button -->
        <div class="navbar__toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
        <!-- Navigation menu -->
        <ul class="navbar__menu">
            <li class="navbar__item">
                <a href="calendarPage.php" class="navbar__links">Calendar</a>
            </li>
            <li class="navbar__item">
                <a href="upcoming.php" class="navbar__links">Upcoming Tasks</a>
            </li>
            <li class="navbar__item">
                <a href="add.php" class="navbar__links">Add Tasks</a>
            </li>
            <li class="navbar__item">
                <a href="results.php" class="navbar__links">Recent Results</a>
            </li>
            <li class="navbar__item">
                <a href="notifications.php" class="navbar__links">Completed Tasks</a>
            </li>
            <li class="navbar__btn">
                <a href="loginPage.php" class="button">Log OUT!</a>
            </li>
        </ul> 
    </div>
</nav>

<!-- Main Section: Displays the main content of the page -->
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

            // If there are results, add them to the subjects array
            if ($subjectResult->num_rows > 0) {
                while ($row = $subjectResult->fetch_assoc()) {
                    $subjects[] = $row['subject_name'];
                }
            }

            // Get the selected subject from the GET request, if any
            $selectedSubject = isset($_GET['subject']) ? $_GET['subject'] : '';
            $NullTaskFeedback = "Not Graded";

            // Prepare the SQL query to get tasks that have been given feed back on
            $sql = "SELECT id, subject_name, task_name, task_feedback, subject_percent, subject_grade, user_id FROM tasks WHERE user_id = ? AND task_feedback != ?";
            
            if ($selectedSubject != '') { // If a subject is selected, add it to the query
                $sql .= " AND subject_name = ?";
            }
            $sql .= " ORDER BY due_date ASC";

            // Use prepared statements to prevent SQL injection
            $stmt = $conn->prepare($sql);
            if ($selectedSubject != '') {
                $stmt->bind_param("iss", $_SESSION['user_id'], $NullTaskFeedback, $selectedSubject);
            } else {
                $stmt->bind_param("is", $_SESSION['user_id'], $NullTaskFeedback);
            }

            $stmt->execute(); // Execute the prepared statement
            $result = $stmt->get_result(); // Get the result of the query

            $tasks = []; // Initialize an array to hold the tasks
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $tasks[] = $row; // Add each task to the tasks array
                }
            }

            // Close the statement and connection
            $stmt->close();
            $conn->close();
            ?>
                
            </div>
            <a href="addResults.php" class="add_result">Add Results</a>
            <div class="main_table">
                <h1>Recent Results Tasks</h1>
                <form method="GET" action="">
                <label for="subject">Filter by subject:</label>
                <select name="subject" id="subject">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?php echo htmlspecialchars($subject); ?>" <?php if ($subject == $selectedSubject) echo 'selected'; ?>><?php echo htmlspecialchars($subject); ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Filter</button>
                </form>
                <table class="task-list">
                    <thead>
                        <tr>
                            <!-- Title for each column -->
                            <th>Id</th>
                            <th>Subject</th>
                            <th>Task Name</th>
                            <th>Feedback</th>
                            <th>Percentage</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loop through tasks and output details in a table format -->
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td><?php echo validateInput($conn,$task['id']); ?></td> 
                                <td><?php echo validateInput($conn,$task['subject_name']); ?></td>
                                <td><?php echo validateInput($conn,$task['task_name']); ?></td>
                                <td><?php echo validateInput($conn,$task['task_feedback']); ?></td>
                                <td><?php echo validateInput($conn,$task['subject_percent']); ?></td>
                                <td><?php echo validateInput($conn,$task['subject_grade']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="php"><?php if (empty($tasks)) {echo '<br>'."NO GRADED RESULTS FOUND";} ?></div>
            </div>
        </div>
    </div>
</div>
<script src="js//app.js"></script>
</body>
</html>

