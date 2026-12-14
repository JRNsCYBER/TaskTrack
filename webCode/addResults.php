<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Add Result - TaskTrack</title>
    <link rel="stylesheet" href="CSS//add.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/121c061837.js" crossorigin="anonymous"></script>

</head>
<body>
<!-- Navbar section -->
    <nav class="navbar">
        <div class="navbar__container">
            <a href="homePage.php" id="navbar__logo"> "<i class="fa-solid fa-calendar-days"></i>" TaskTrack</a>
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
                        Login OUT
                    </a>
                </li>
            </ul> 
        </div>
    </nav>

    <!-- Main Section -->
    <form method="POST" action="addResults.php">
     <div class="main">
        <div class="main__container">
            <div class="main__content">
            <h2> Add Result </h2> <h4> Please enter task and reult details below: </h4>
                <div class="main__form">

                        <a><h3> Comments/Feedback: </h3></a>
                        <input type="text" name="comments" id="comments"required><br>

                        <h3> Percentage (%): </h3>
                        <input type="number" name="percentage" id="prcnt" placeholder="e.g 1-100" required><br>

                        <h3> Grade: </h3>
                        <input type="text" name="grade" id="grade" placeholder="e.g. A,B,C,D,E" required><br>

                        
                        <h3> Subject relation Id: </h3>
                        <input type="numeric" name="id" id="sub_id" placeholder="e.g. 14" required><br>

                        
                        
                </div>
                <div class="main__php">
                <?php
                session_start();
                if(!isset($_SESSION['user_id'])) {
                    $_SESSION['error'] = "Not Logged in";
                    header('Location:../loginPage.php');
                }
                // Database connection configuration
                $servername = "localhost"; // server
                $username = "root";
                $password = "";
                $dbname = "tracktrack_account_info"; // database

                // Database connection
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Check if the connection was successful
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error); // Stop execution if connection fails
                }

                // Function to validate and sanitize input data
                function validateInput($conn, $data) {
                    $data = trim($data); // Remove whitespace from the beginning and end of a string
                    $data = stripslashes($data); // Un-quote a quoted string
                    $data = htmlspecialchars($data); // Convert special characters to HTML entities
                    $data = mysqli_real_escape_string($conn, $data); // Special code to prevent direct SQL injection
                    return $data;
                }

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    // Validate and sanitize POST data
                    $feedback = validateInput($conn, $_POST['comments']);
                    $subjectGrd = validateInput($conn, $_POST['grade']);
                    $subjectPrcnt = validateInput($conn, $_POST['percentage']);
                    $subjectId = validateInput($conn, $_POST['id']);

                    // Input validation
                    $errors = []; // Initialize an array to hold any errors

                    // Check if the subject grade is valid
                    if (!in_array($subjectGrd, ['A', 'B', 'C', 'D', 'E'])) {
                        // If the grade is not one of the valid options, add an error message to the array
                        $errors[] = "Please enter a valid grade (A, B, C, D, E)."; // Same as array_push
                    }

                    // Check if the subject percentage is valid
                    if (!is_numeric($subjectPrcnt) || $subjectPrcnt < 1 || $subjectPrcnt > 100) {
                        // If the percentage is not a number or is not between 1 and 100, add an error message to the array
                        $errors[] = "Please enter a valid percentage (1-100)."; // Same as array_push
                    }

                    // If validation passes, prepare and execute the SQL statement
                    if (empty($errors)) {
                        $sql = "UPDATE tasks SET task_feedback = ?, subject_percent = ?, subject_grade = ? WHERE id = ?";
                        $stmt = $conn->prepare($sql); // Prepare statement so it is ready to run

                        if ($stmt === false) {
                            die("Prepare failed: " . $conn->error);
                        }

                        $stmt->bind_param("sdsi", $feedback, $subjectPrcnt, $subjectGrd, $subjectId); //replaces '?' with the varibles respectivly 

                        if ($stmt->execute()) { // There is no need to add === true due to the fact that it can only exist if it is true
                            echo "Result added successfully.";
                        } else {
                            echo "Error: " . $stmt->error;
                            echo "Something went wrong, please try again later.";
                        }

                        // Close the statement
                        $stmt->close();
                    } else {
                        // Display validation errors
                        foreach ($errors as $error) {
                            echo $error . "<br>";
                        }
                    }

                    // Close the database connection
                    $conn->close();
                }
                ?>
                </div>
            <br>        
                    <button class="main__btn"> <a type="submit" name="submit" id= "submit" > Create </button> 
             
            </div>
            <div class="main__img--container">
                <img src="CSS/images//createAcc.svg" alt="CreateAcc page" id="main__img">
            </div>
        </div>
     </div>
    </form>

    <script src="js//app.js"></script>
</body>
</html>