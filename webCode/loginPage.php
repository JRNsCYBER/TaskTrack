<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login - TaskTrack</title>
    <link rel="stylesheet" href="CSS//loginPage.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/121c061837.js" crossorigin="anonymous"></script>

</head>
<body>
<!-- Navbar section -->
    <nav class="navbar">
        <div class="navbar__container">
            <a href="loginPage.php" id="navbar__logo"> "<i class="fa-solid fa-calendar-days"></i>" TaskTrack</a>
            <div class="navbar__toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
            <ul class="navbar__menu">
                <li class="navbar__item">
                    <a href="" class="navbar__links">
                        Calendar
                    </a>
                </li>
                <li class="navbar__item">
                    <a href="" class="navbar__links">
                        Upcoming Tasks
                    </a>
                </li>
                <li class="navbar__item">
                    <a href="" class="navbar__links">
                        Add Tasks
                    </a>
                </li>
                <li class="navbar__item">
                    <a href="" class="navbar__links">
                        Recent Results
                    </a>
                </li>
                <li class="navbar__item">
                    <a href="" class="navbar__links">
                    Completed Tasks 
                    </a>
                </li>
                <li class="navbar__btn">
                    
                       <h3> Logging In... </h3> 
                   
                </li>
            </ul> 
        </div>
    </nav>

    <!-- Main Section -->
    <form method="post" action="loginPage.php">
     <div class="main">
        <div class="main__container">
            <div class="main__content">
                <h2> Login Details </h2> <h4> Don't have one? To create an account <a href="createAcc.php"> CLICK HERE </a>  </h4>
                <div class="main__form">
                         <h3>Email</h3>
                        <input type="text" name="email" id="email"required>
                        
            <br>
                        <h3> Password: </h3>
                        <input type="password" name="password" id="password"required><br>
                        
                </div> 
                 <div class="main__php__message">
            <?php
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "tracktrack_account_info";
                    
                    // Establishing database connection
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    
                    // Check if the connection was successful
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    
                    // Function to validate and sanitize input data
                    function validateInput($conn, $data) {
                        $data = trim($data);
                        $data = stripslashes($data);
                        $data = htmlspecialchars($data);
                        $data = mysqli_real_escape_string($conn, $data);
                        return $data;
                    }
                    
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $email = validateInput($conn, $_POST['email']);
                        $pwd = validateInput($conn, $_POST['password']);
                    
                        // Prepare and execute the SQL statement to fetch the user
                        $sql = "SELECT * FROM users WHERE email=?";
                        $stmt = $conn->prepare($sql);
                        if ($stmt === false) {
                            die("Prepare failed: " . $conn->error);
                        }
                    
                        $stmt->bind_param("s", $email);
                        $stmt->execute();
                        $result = $stmt->get_result();
                    
                        if ($result->num_rows > 0) {
                            $row = $result->fetch_assoc();
                            // Verify the hashed password
                            if (password_verify($pwd, $row['pwd'])) {
                                session_start();
                                $_SESSION['user_id'] = $row['id'];
                                 
                                header("Location: homePage.php");
                                // Redirect to a home page or set session variables here
                            } else {
                                echo "Invalid password. Please try again.";
                            }
                        } else {
                            echo "No account found with that email address.";
                        }
                    
                        $stmt->close();
                        $conn->close();
                    }
                    ?>
                    
            </div>       
            <br>        
                    <button class="main__btn"> <a type="submit" id= "submit" > Login </button> 
             
            </div>
            
            <div class="main__img--container">
                <img src="CSS/images/loginPage.svg" alt="login page" id="main__img">
            </div>
        </div>
     </div>
    </form>

    <script src="js//app.js"></script>
</body>
</html>