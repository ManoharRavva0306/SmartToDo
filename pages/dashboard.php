<?php
session_start();
$activePage = 'dashboard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SmartTodo</title>
    <script src="../assets/js/theme.js"></script>
    <link rel="stylesheet" href="../assets/css/theme.css?v=2">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=2">
</head>
<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="page-container">
                <header class="page-header">
                    <div class="page-header-title">
                        <h1 id="welcomeMessage">Welcome back!</h1>
                        <p id="todaySubtitle">Here's what's happening with your tasks today.</p>
                    </div>
                    <div class="header-actions">
                        <a href="notifications.php" class="icon-btn" title="Notifications" aria-label="Notifications">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            <span class="notification-badge-dot" id="notificationDot"></span>
                        </a>
                        <a href="settings.php" class="user-avatar-chip" id="userAvatar" title="Account settings">U</a>
                    </div>
                </header>

                <section class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon total" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 11l3 3L22 4"></path>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                            </svg>
                        </div>
                        <div class="stat-body">
                            <p class="stat-label">Total Tasks</p>
                            <div class="stat-value-row">
                                <h2 class="stat-value" id="totalTasks">0</h2>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon completed" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 16 9.5"></polyline>
                            </svg>
                        </div>
                        <div class="stat-body">
                            <p class="stat-label">Completed</p>
                            <div class="stat-value-row">
                                <h2 class="stat-value" id="completedTasks">0</h2>
                                <span class="stat-chip" id="completionPercent">0%</span>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon progress" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div class="stat-body">
                            <p class="stat-label">In Progress</p>
                            <div class="stat-value-row">
                                <h2 class="stat-value" id="inProgressTasks">0</h2>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon priority" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </div>
                        <div class="stat-body">
                            <p class="stat-label">High Priority</p>
                            <div class="stat-value-row">
                                <h2 class="stat-value" id="highPriorityTasks">0</h2>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="dashboard-grid">
                    <div class="surface-card">
                        <div class="card-header">
                            <div class="card-header-text">
                                <h2>My Tasks</h2>
                                <p>Your latest tasks across projects</p>
                            </div>
                            <div class="card-header-actions">
                                <a href="tasks.php" class="btn btn-ghost">View all</a>
                                <button type="button" id="addTaskButton" class="btn btn-primary">+ Add Task</button>
                            </div>
                        </div>
                        <div id="taskList" class="task-list">
                            <div class="empty-state">
                                <p>Loading tasks...</p>
                            </div>
                        </div>
                    </div>

                    <div class="surface-card">
                        <div class="card-header">
                            <div class="card-header-text">
                                <h2>Upcoming Deadlines</h2>
                                <p>Tasks scheduled soon</p>
                            </div>
                            <div class="card-header-actions">
                                <a href="calendar.php" class="btn btn-ghost">Calendar</a>
                            </div>
                        </div>
                        <div id="upcomingTasks" class="upcoming-list">
                            <div class="empty-state">
                                <p>Loading upcoming tasks...</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="ai-banner">
                    <div class="ai-banner-left">
                        <div class="ai-banner-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2a4 4 0 0 1 4 4v1h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2v2a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-2H6a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h2V6a4 4 0 0 1 4-4z"></path>
                                <circle cx="9.5" cy="12" r="1"></circle>
                                <circle cx="14.5" cy="12" r="1"></circle>
                            </svg>
                        </div>
                        <div class="ai-banner-text">
                            <h2>SmartTodo AI Assistant</h2>
                            <p>Prioritize your workload, break complex goals into steps, and build a focused plan.</p>
                        </div>
                    </div>
                    <a href="ai-assistant.php" class="btn btn-primary">Open AI Assistant</a>
                </section>
            </div>
        </main>
    </div>

    <div id="taskModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <h2>Add New Task</h2>
                    <p>Create a task and stay on top of your schedule.</p>
                </div>
                <button type="button" id="closeTaskModal" class="close-modal" aria-label="Close">×</button>
            </div>
            <form id="taskForm">
                <div class="form-group">
                    <label for="taskTitle">Task Title</label>
                    <input type="text" id="taskTitle" placeholder="e.g. Complete project proposal" required>
                </div>
                <div class="form-group">
                    <label for="taskDescription">Description</label>
                    <textarea id="taskDescription" placeholder="Add context or notes..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="taskPriority">Priority</label>
                        <select id="taskPriority">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="taskProject">Project (optional)</label>
                        <select id="taskProject">
                            <option value="">No project</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="taskDueDate">Due Date</label>
                        <input type="date" id="taskDueDate">
                    </div>
                    <div class="form-group">
                        <label for="taskDueTime">Due Time</label>
                        <input type="time" id="taskDueTime">
                    </div>
                </div>
                <p id="taskMessage" class="form-message"></p>
                <div class="modal-actions">
                    <button type="button" id="cancelTaskButton" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editTaskModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <h2>Edit Task</h2>
                    <p>Update task details, status, or deadline.</p>
                </div>
                <button type="button" id="closeEditTaskModal" class="close-modal" aria-label="Close">×</button>
            </div>
            <form id="editTaskForm">
                <input type="hidden" id="editTaskId">
                <div class="form-group">
                    <label for="editTaskTitle">Task Title</label>
                    <input type="text" id="editTaskTitle" required>
                </div>
                <div class="form-group">
                    <label for="editTaskDescription">Description</label>
                    <textarea id="editTaskDescription" placeholder="Add context or notes..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editTaskPriority">Priority</label>
                        <select id="editTaskPriority">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editTaskStatus">Status</label>
                        <select id="editTaskStatus">
                            <option value="todo">To Do</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editTaskDueDate">Due Date</label>
                        <input type="date" id="editTaskDueDate">
                    </div>
                    <div class="form-group">
                        <label for="editTaskDueTime">Due Time</label>
                        <input type="time" id="editTaskDueTime">
                    </div>
                </div>
                <p id="editTaskMessage" class="form-message"></p>
                <div class="modal-actions">
                    <button type="button" id="cancelEditTaskButton" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/app.js"></script>
    <script src="../assets/js/dashboard.js"></script>
</body>
</html>
