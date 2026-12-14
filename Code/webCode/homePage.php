<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Home - TaskTrack</title>
    <link rel="stylesheet" href="CSS/homePage.css"/>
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
                        Recent Notifications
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
                <h1> TaskTrack </h1>
                <h2> The app that keeps you on track </h2>
                <div class="main__clock">
                <div class="clock__container">
                        <div class="clock">
                            <div id="Date">Monday 1 January 2000</div>
                            <ul>
                                <li id="hours">00</li>
                                <li id="point">:</li>
                                <li id="min">00</li>
                                <li id="point">:</li>
                                <li id="sec">00</li>
                            </ul>
                        </div>
                    </div>
                    <div class="main__js">
                    <script src=""></script>
                        <script>

                            function clock(){
                                
                                var monthNames = [ "January", "February", "March", "April", "May", "June", 
                                "July", "August", "September", "October", "November", "December" ]; //array containing month names
                                var dayNames= ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"]//array containing day names

                                var today = new Date(); //variable containing todays date

                                document.getElementById('Date').innerHTML = (dayNames[today.getDay()] + " " + //Updates the HTML element with the ID Date to display the current day of the week, day of the month, month, and year. 
                                //This uses the dayNames array to get the name of the day, today.getDate() to get the day of the month, the monthNames array to get the name of the month, and today.getFullYear() to get the year.
                                today.getDate() + ' ' + monthNames[today.getMonth()] + ' ' +today.getFullYear());

                                
                                var h = today.getHours(); //gets current hour and sets it to h
                                var m = today.getMinutes(); //gets current minute and sets it to h
                                var s = today.getSeconds(); //gets current sen and sets it to h
                                var day = h<11 ? 'AM': 'PM'; //simple calculation to determine wether it is am or pm

                                //adds leading zero so that two degits are always seen, it helps with appearance
                                h = h<10? '0'+h: h;
                                m = m<10? '0'+m: m;
                                s = s<10? '0'+s: s;               

                                //enters the details into their containers repectively
                                document.getElementById('hours').innerHTML = h;
                                document.getElementById('min').innerHTML = m;
                                document.getElementById('sec').innerHTML = s;
                                
                                //Calls the clock function every 100 milliseconds using setInterval, ensuring the displayed time is updated frequently.
                            }var inter = setInterval(clock,100);

                        </script>
                    </div>
                </div>
                <br>
                 
            </div>
            <div class="main__img--container">
                <img src="CSS/images/CalendarHomePageImg.svg" alt="CalendarHomePageImg" id="main__img">
            </div>
        </div>
     </div>

    <!-- 'Select where to go' Section -->
     <div class="services">
        <h1> What would you like to view </h1> <br> <h2> Time is at the essens </h2>
        <div class="services__container">
            <div class="services__card">
                <h3>Calendar</h3>
                <p>Mark Your Moments, Embrace Each Day!</p>
                <button><a href="calendarPage.php">Go To Calendar</a></button>
            </div>
            <div class="services__card">
                <h3>Upcoming Tasks</h3>
                <p>Stay Ahead, Get It Done!</p>
                <button><a href="upcoming.php">View Upcoming Tasks</a></button>
            </div>
            <div class="services__card">
                <h3>Add Task</h3>
                <p>Tackle Tasks, Achieve Goals!</p>
                <button><a href="add.php">Add Task</a></button>
            </div>
        </div>
     </div>
    <script src="js//app.js"></script>
</body>
</html>