<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Delete Task - TaskTrack</title>
    <link rel="stylesheet" href="CSS//deletePage.css"/>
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
    <form method="POST" action="deleteTask.php">
     <div class="main">
        <div class="main__container">
            <div class="main__content">
                <div class="main__form__alignment">
            <h2 id="delete__title"> Delete Tasks </h2> <h4 id="delete__details"> Please enter task details: </h4>
                <div class="main__form">

                        
                        <h3> Subject Id: </h3>
                        <input type="number" name="id" id="sub_id" placeholder="e.g. 14" required><br>

                        
                    
                </div>       
                </div>
                <div class="main__php">
                <?php
                session_start();
                if(!isset($_SESSION['user_id'])) {
                    $_SESSION['error'] = "Not Logged in";
                    header('Location:../loginPage.php');
                }
                   // DB link and connection, without this the db connection would not work
                $servername = "localhost"; //server
                $username = "root"; 
                $password = ""; 
                $dbname = "tracktrack_account_info";//db name 

                   
                    $conn = new mysqli($servername, $username, $password, $dbname);

                   
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $subjectId = $_POST['id'];
                        

                    
                        // sql to delete a record
                        $sql = "DELETE FROM tasks WHERE id=$subjectId ";

                        if ($conn->query($sql) === TRUE) {
                        echo "Task successfully deleted <br> Please continue using TaskTrack as normal";
                        } else {
                            echo "Error deleting record: " . $conn->error;
                        }

                        $conn->close();
                    }
                    

                    
                    ?>
                
                </div>
                        
            <br>        
                    <button class="main__btn"> <a type="submit" name="submit" id= "submit" > Delete </button> 
             
            </div>
            <div class="main__img--container">
                <img src="CSS/images/deleteTask.svg" alt="CreateAcc page" id="main__img">
            </div>
        </div>
     </div>
    </form>

    <script src="js//app.js"></script>
</body>
</html>