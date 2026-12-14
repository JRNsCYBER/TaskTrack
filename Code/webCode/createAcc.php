<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Create - TaskTrack</title>
    <link rel="stylesheet" href="CSS//createAcc.css"/>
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
                    <a href="loginPage.php" class="button">
                        Login
                    </a>
                </li>
            </ul> 
        </div>
    </nav>

    <!-- Main Section -->
    <form method="POST" action="createAcc.php">
     <div class="main">
        <div class="main__container">
            <div class="main__content">
            <h2> Account Details </h2> <h4> Please enter your account details below: </h4>
                <div class="main__form">
                        <h3>Full Name:</h3>
                        <input type="text" name="name" id="name" required>
                        
            <br>
                        <h3>Email</h3>
                        <input type="text" name="email" id="email"required>
                        
            <br>
                        <h3> Password: </h3>
                        <input type="password" name="password" id="password"required><br>

                        <h3> Re-Password: </h3>
                        <input type="password" name="re-password" id="re-password"required><br>
                        
                </div>
                <div class="main__php">
                <?php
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

                        $username = validateInput($conn,$_POST['name']);
                        $pwd = validateInput($conn,$_POST['password']);
                        $email =  validateInput($conn,$_POST['email']);
                        $re_pwd =  validateInput($conn,$_POST['re-password']);
                    
                    // Check if the email already exists
                    $checkEmailSql = "SELECT * FROM users WHERE email='$email'";
                    $emailResult = $conn->query($checkEmailSql);

                    if ($emailResult->num_rows > 0) {//email existance check
                        echo "Error: email already registered";
                    } else {

                    if ($re_pwd == $pwd){
                        
                        $hashed_pwd = password_hash($pwd, PASSWORD_DEFAULT);

                        $sql = "INSERT INTO users (username, pwd, email) VALUES (?,?,?)";
                        $stmt = $conn->prepare($sql);

                        if ($stmt === false) {
                            die("Prepare failed: " . $conn->error);
                        }

                        $stmt->bind_param("sss", $username, $hashed_pwd, $email);

                        if ($stmt->execute()) {
                            echo "New account created successfully ";
                            echo "Thank you for registering $username, Please login using the login button on the navigation bar above or the 
                            drop down menu.";
                        } else {
                            echo "Error: " . $sql . "<br>" . $stmt->error;
                        }
                        $stmt->close();
                    }
                    else {echo "Please Ensure your Passwords are the same";};
                    }

                    $conn->close();
                    }
                    
                    ?>
                
                </div>
                        
            <br>        
                    <button class="main__btn"> <a type="submit" name="submit" id= "submit" > Create </button> 
             
            </div>
            <div class="main__img--container">
                <img src="CSS/images/createAcc.svg" alt="CreateAcc page" id="main__img">
            </div>
        </div>
     </div>
    </form>

    <script src="js//app.js"></script>
</body>
</html>