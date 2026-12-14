<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Add Task - TaskTrack</title>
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
    <form method="POST" action="add.php">
     <div class="main">
        <div class="main__container">
            <div class="main__content">
            <h2> Add Task </h2> <h4> Please enter task details below: </h4>
                <div class="main__form">
                        <h3>Subject:</h3>
                        <input type="text" name="subject" id="sub" placeholder="Xxxx" required>
                        
            <br>
                        <h3>Task Name</h3>
                        <input type="text" name="taskName" id="task"required>
                        
            <br>
                        <a><h3> Comments/Notes/Criteria: </h3></a>
                        <input type="text" name="comments" id="comments"required><br>

                        <h3> Due Date: </h3>
                        <input type="datetime-local" name="dueDate" id="date" required><br>

                        
                </div>
                <div class="main__php">
                <?php
                session_start();
                if(!isset($_SESSION['user_id'])) {
                    $_SESSION['error'] = "Not Logged in";
                    header('Location:../loginPage.php');
                }
                    $servername = "localhost";
                    $username = "root"; 
                    $password = ""; 
                    $dbname = "tracktrack_account_info";

                   
                    $conn = new mysqli($servername, $username, $password, $dbname);

                   
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    function validateInput($conn, $data) { //function to ensure the data is safe for display and ensures that no spl injects can be made
                        $data = trim($data); //Strip whitespace (or other characters) from the beginning and end of a string
                        $data = stripslashes($data); //Un-quotes a quoted string
                        $data = htmlspecialchars($data); //Convert special characters to HTML entities
                        $data = mysqli_real_escape_string($conn, $data); //escapes special characters in a string for use in an SQL statement, taking into account the current charset of the connection
                        return $data;
                    }

                    if ($_SERVER["REQUEST_METHOD"] == "POST") {

                        $subject = validateInput($conn,$_POST['subject']);
                        $taskName = validateInput($conn,$_POST['taskName']);
                        $comments =  validateInput($conn,$_POST['comments']);
                        $dueDate =  validateInput($conn,$_POST['dueDate']);

                        $sql = "INSERT INTO tasks (subject_name, task_name, comments, due_date, user_id) VALUES (?,?,?,?,?)";
                        $stmt = $conn->prepare($sql);//prepares statemnet so it is ready to run

                        if ($stmt === false) {
                            die("Prepare failed: " . $conn->error);
                        }

                        $stmt->bind_param("sssss", $subject, $taskName, $comments, $dueDate, $_SESSION['user_id']);//extra validation to prevent sql injects

                        if ($stmt->execute()) { //there is no need to add === ture due to the fact that it can only exist if it is true
                            
                            echo "New task added successfully ";
                            echo "You have a $subject $taskName on $dueDate";
                        } else {
                            echo "Error: " . $sql . "<br>" . $stmt->error;
                        }
                        $stmt->close();
                    }
                      

                    $conn->close();
                    
                    
                    ?>
                
                </div>
                        
            <br>        
                    <button class="main__btn"> <a type="submit" name="submit" id= "submit" > Create </button> 
             
            </div>
            <div class="main__img--container">
                <img src="CSS/images/completed.svg" alt="CreateAcc page" id="main__img">
            </div>
        </div>
     </div>
    </form>

    <script src="js//app.js"></script>
</body>
</html>