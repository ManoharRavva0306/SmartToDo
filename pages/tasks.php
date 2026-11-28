<?php
session_start();
$activePage = 'tasks.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks | SmartTodo</title>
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
                        <h1>My Tasks</h1>
                        <p>Search, filter, and manage all your tasks in one place.</p>
                    </div>
                    <div class="header-actions">
                        <button type="button" id="openTaskModal" class="btn btn-primary">+ Add Task</button>
                    </div>
                </header>

                <section class="surface-card filter-card">
                    <div class="filter-grid">
                        <div class="search-field">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" id="searchInput" class="control-input" placeholder="Search tasks by title or notes...">
                        </div>
                        <select id="statusFilter" class="control-select">
                            <option value="all">All Status</option>
                            <option value="todo">To Do</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                        <select id="priorityFilter" class="control-select">
                            <option value="all">All Priority</option>
                            <option value="high">High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </select>
                        <select id="projectFilter" class="control-select">
                            <option value="all">All Projects</option>
                        </select>
                        <select id="sortFilter" class="control-select">
                            <option value="created">Latest Created</option>
                            <option value="due">Due Date</option>
                            <option value="priority">Priority</option>
                            <option value="title">Title (A-Z)</option>
                        </select>
                        <button type="button" id="refreshTasks" class="btn btn-secondary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="23 4 23 10 17 10"></polyline>
                                <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                            </svg>
                            <span>Refresh</span>
                        </button>
                    </div>
                </section>

                <section class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon total" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="8" y1="6" x2="21" y2="6"></line>
                                <line x1="8" y1="12" x2="21" y2="12"></line>
                                <line x1="8" y1="18" x2="21" y2="18"></line>
                                <line x1="3" y1="6" x2="3.01" y2="6"></line>
                                <line x1="3" y1="12" x2="3.01" y2="12"></line>
                                <line x1="3" y1="18" x2="3.01" y2="18"></line>
                            </svg>
                        </div>
                        <div class="stat-body">
                            <p class="stat-label">Total Tasks</p>
                            <h2 class="stat-value" id="totalCount">0</h2>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon priority" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                            </svg>
                        </div>
                        <div class="stat-body">
                            <p class="stat-label">To Do</p>
                            <h2 class="stat-value" id="todoCount">0</h2>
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
                            <h2 class="stat-value" id="progressCount">0</h2>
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
                            <h2 class="stat-value" id="completedCount">0</h2>
                        </div>
                    </div>
                </section>

                <section class="surface-card">
                    <div class="card-header">
                        <div class="card-header-text">
                            <h2>All Tasks</h2>
                            <p>Click the circle to mark tasks complete or open edit for subtasks</p>
                        </div>
                        <span id="taskCount" class="badge status-todo">0 tasks</span>
                    </div>
                    <div id="taskList" class="task-list">
                        <div class="empty-state">
                            <p>Loading tasks...</p>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <div id="taskModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <h2>Add Task</h2>
                    <p>Add a task and assign priority, project, or deadline.</p>
                </div>
                <button type="button" id="closeTaskModal" class="close-modal" aria-label="Close">×</button>
            </div>
            <form id="taskForm">
                <div class="form-group">
                    <label for="taskTitle">Task Title</label>
                    <input type="text" id="taskTitle" placeholder="Enter task title" required>
                </div>
                <div class="form-group">
                    <label for="taskDescription">Description</label>
                    <textarea id="taskDescription" placeholder="Enter task description"></textarea>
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
                        <label for="taskStatus">Status</label>
                        <select id="taskStatus">
                            <option value="todo" selected>To Do</option>
                            <option value="in_progress">In Progress</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="taskProject">Project (optional)</label>
                    <select id="taskProject">
                        <option value="">No project</option>
                    </select>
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
                    <p>Modify details or manage subtasks.</p>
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
                    <textarea id="editTaskDescription"></textarea>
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

                <div class="subtasks-panel">
                    <div class="subtasks-header">
                        <h3>Subtasks</h3>
                        <span id="subtaskProgress" class="badge status-todo">0/0</span>
                    </div>
                    <div class="subtask-add-row">
                        <input type="text" id="newSubtaskInput" placeholder="Add a subtask step...">
                        <button type="button" id="addSubtaskBtn" class="btn btn-secondary btn-sm">Add</button>
                    </div>
                    <div id="subtaskList" class="subtask-list">
                        <p class="subtask-empty">Loading subtasks...</p>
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
    <script src="../assets/js/tasks.js"></script>
</body>
</html>
