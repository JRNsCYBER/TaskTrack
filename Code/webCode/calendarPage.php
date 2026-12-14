<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Calendar Tasks - TaskTrack</title>
    <link rel="stylesheet" href="CSS//calendar.css"/>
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
                        Log OUT!
                    </a>
                </li>
            </ul> 
        </div>
    </nav>

<!-- Main Calendar Section -->   
 <div class="main">
    <h1>TaskTrack Calendar</h1>
    <div class="main__php__connect">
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

            $sql = "SELECT id, subject_name, task_name, comments, due_date FROM tasks WHERE user_id = ?";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i",$_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();

            $tasks = [];
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $tasks[] = $row;
                }
            }

            $conn->close();
            ?>
    </div>
<div class="main__calendar">
        <button id="prev-month"><a>Previous Month</a></button>
        <span id="current-month-year"></span>
        <button id="next-month"><a>Next Month</a></button>
    </div>
    <div id="calendar-container"></div> <!-- This has a lot of comments to help me incase I forget what something is doing ref.https://codingfleet.com/code-explainer/javascript/ -->
            <script>
                // Initialize currentYear to the current year (four-digit number)
                let currentYear = new Date().getFullYear();

                // Initialize currentMonth to the current month (zero-based index: 0 for January, 11 for December)
                let currentMonth = new Date().getMonth();

                // Retrieve tasks data from server-side PHP and store it in the js tasks array
                const tasks = <?php echo json_encode($tasks); ?>;

                // Function to create and display the calendar for a specific year and month
                function createCalendar(year, month) {
                    // Select the HTML element with id 'calendar-container' and assign it to the container variable
                    const container = document.getElementById('calendar-container');

                    // Clear any existing content inside the calendar container
                    container.innerHTML = '';

                    // Create a new HTML <table> element and assign it to the calendar variable
                    const calendar = document.createElement('table');
                    calendar.className = 'calendar'; // Set the CSS class name of the calendar element to 'calendar'

                    // Create the header row for days of the week
                    const header = calendar.insertRow();
                    const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                    for (const day of days) {
                        const th = document.createElement('th');
                        th.textContent = day;
                        header.appendChild(th);
                    }

                    // Calculate the first day of the month and the number of days in the month
                    const firstDay = new Date(year, month, 1).getDay();
                    const daysInMonth = new Date(year, month + 1, 0).getDate();

                    // Initialize a new row in the calendar table
                    let row = calendar.insertRow();

                    // Add empty cells for days before the first day of the month
                    for (let i = 0; i < firstDay; i++) {
                        row.appendChild(document.createElement('td'));
                    }

                    // Get the current date
                    const today = new Date();

                    // Loop through each day in the month
                    for (let i = 1; i <= daysInMonth; i++) {
                        // If the current row already has 7 cells (one for each day of the week), create a new row
                        if (row.cells.length === 7) {
                            row = calendar.insertRow();
                        }

                        // Create a new cell for the current day
                        const cell = document.createElement('td');
                        cell.textContent = i;

                        // Highlight the cell i f it corresponds to today's date
                        if (year === today.getFullYear() && month === today.getMonth() && i === today.getDate()) {
                            cell.className = 'today';
                        }

                        // Convert the cell date to a Date object for comparison with task due dates
                        const cellDate = new Date(year, month, i);

                        // Loop through tasks and display those due on the current date
                        tasks.forEach(task => {
                            const taskDate = new Date(task.due_date);
                            if (taskDate.toDateString() === cellDate.toDateString()) {
                                // Create a div for each task and display its subject name
                                const taskDiv = document.createElement('div');
                                taskDiv.className = 'task';
                                taskDiv.textContent = task.subject_name;

                                // Add an onclick event to display task details in an alert
                                taskDiv.onclick = () => {
                                    alert(`Task: ${task.task_name}\nDue Date: ${task.due_date}\n\nComments: ${task.comments}`);
                                };

                                // Append the task div to the cell
                                cell.appendChild(taskDiv);
                            }
                        });

                        // Append the cell to the current row in the calendar
                        row.appendChild(cell);
                    }

                    // Append the calendar table to the calendar container in the HTML
                    container.appendChild(calendar);

                    // Update the text content of the element with id 'current-month-year' to display the current month and year
                    document.getElementById('current-month-year').textContent = `${monthNames[month]} ${year}`;
                }

                // Array of month names for display purposes
                const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

                // Event listener for the previous month button
                document.getElementById('prev-month').addEventListener('click', () => {
                    // Decrement the currentMonth variable and adjust currentYear if necessary
                    currentMonth--;
                    if (currentMonth < 0) {
                        currentMonth = 11; // Wrap around to December
                        currentYear--;
                    }

                    // Call createCalendar function with updated year and month
                    createCalendar(currentYear, currentMonth);
                });

                // Event listener for the next month button
                document.getElementById('next-month').addEventListener('click', () => {
                    // Increment the currentMonth variable and adjust currentYear if necessary
                    currentMonth++;
                    if (currentMonth > 11) {
                        currentMonth = 0; // Wrap around to January
                        currentYear++;
                    }

                    // Call createCalendar function with updated year and month
                    createCalendar(currentYear, currentMonth);
                });

                // Initialize the calendar display with the current year and month
                createCalendar(currentYear, currentMonth);

            </script>
    </div>
    <script src="js//app.js"></script>
</body>
</html>
