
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

            