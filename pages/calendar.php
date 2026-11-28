<?php
session_start();
$activePage = 'calendar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar | SmartTodo</title>
    <script src="../assets/js/theme.js"></script>
    <link rel="stylesheet" href="../assets/css/theme.css?v=2">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=2">
    <link rel="stylesheet" href="../assets/css/calendar.css?v=2">
</head>
<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="page-container">
                <header class="page-header">
                    <div class="page-header-title">
                        <h1>Calendar</h1>
                        <p id="calendarSubtitle">View and check off your tasks by due date.</p>
                    </div>
                    <div class="calendar-controls">
                        <button type="button" id="previousMonth" class="calendar-nav-btn" aria-label="Previous month">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <div id="monthTitle" class="month-title">Loading...</div>
                        <button type="button" id="nextMonth" class="calendar-nav-btn" aria-label="Next month">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                        <button type="button" id="todayButton" class="btn btn-secondary">Today</button>
                    </div>
                </header>

                <section class="surface-card calendar-card">
                    <div class="calendar-weekdays">
                        <div class="weekday">Sun</div>
                        <div class="weekday">Mon</div>
                        <div class="weekday">Tue</div>
                        <div class="weekday">Wed</div>
                        <div class="weekday">Thu</div>
                        <div class="weekday">Fri</div>
                        <div class="weekday">Sat</div>
                    </div>
                    <div id="calendarGrid" class="calendar-grid"></div>
                </section>

                <section class="surface-card selected-date-panel">
                    <div class="card-header">
                        <div class="card-header-text">
                            <h2 id="selectedDateTitle">Today</h2>
                            <p id="selectedDateCount">Select a day on the calendar to inspect scheduled tasks</p>
                        </div>
                        <a href="tasks.php" class="btn btn-ghost">Manage in Tasks →</a>
                    </div>
                    <div id="selectedDateTasks" class="task-list">
                        <div class="empty-state">
                            <p>Loading schedule...</p>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="../assets/js/app.js"></script>
    <script src="../assets/js/calendar.js"></script>
</body>
</html>
