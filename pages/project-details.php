<?php
session_start();
$activePage = 'projects.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Details | SmartTodo</title>
    <script src="../assets/js/theme.js"></script>
    <link rel="stylesheet" href="../assets/css/theme.css?v=2">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=2">
</head>
<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="page-container">
                <a href="projects.php" class="back-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>Back to Projects</span>
                </a>

                <section class="surface-card project-hero">
                    <div class="project-hero-left">
                        <div class="large-project-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </div>
                        <div class="project-hero-text">
                            <h1 id="projectName">Loading project...</h1>
                            <p id="projectDescription">Please wait while project details load.</p>
                            <div class="project-hero-progress">
                                <div class="project-progress-label">
                                    <span>Completion</span>
                                    <span id="projectProgressText">0 of 0 completed</span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill" id="projectProgressFill" style="width:0%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="addProjectTaskButton" class="btn btn-primary">+ Add Task</button>
                </section>

                <section class="surface-card">
                    <div class="card-header">
                        <div class="card-header-text">
                            <h2>Project Tasks</h2>
                            <p>All tasks linked to this project</p>
                        </div>
                        <span id="taskCount" class="badge status-todo">0 tasks</span>
                    </div>
                    <div id="projectTaskList" class="task-list">
                        <div class="empty-state">
                            <p>Loading tasks...</p>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <div id="projectTaskModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <h2>Add Project Task</h2>
                    <p>Create a new task inside this project.</p>
                </div>
                <button type="button" id="closeProjectTaskModal" class="close-modal" aria-label="Close">×</button>
            </div>
            <form id="projectTaskForm">
                <div class="form-group">
                    <label for="projectTaskTitle">Task Title</label>
                    <input type="text" id="projectTaskTitle" placeholder="Enter task title" required>
                </div>
                <div class="form-group">
                    <label for="projectTaskDescription">Description</label>
                    <textarea id="projectTaskDescription" rows="4" placeholder="Add task details..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="projectTaskPriority">Priority</label>
                        <select id="projectTaskPriority">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="projectTaskDueDate">Due Date</label>
                        <input type="date" id="projectTaskDueDate">
                    </div>
                </div>
                <p id="projectTaskMessage" class="form-message"></p>
                <div class="modal-actions">
                    <button type="button" id="cancelProjectTaskButton" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editProjectTaskModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <h2>Edit Project Task</h2>
                    <p>Update details, status, or schedule.</p>
                </div>
                <button type="button" id="closeEditProjectTaskModal" class="close-modal" aria-label="Close">×</button>
            </div>
            <form id="editProjectTaskForm">
                <input type="hidden" id="editProjectTaskId">
                <div class="form-group">
                    <label for="editProjectTaskTitle">Task Title</label>
                    <input type="text" id="editProjectTaskTitle" required>
                </div>
                <div class="form-group">
                    <label for="editProjectTaskDescription">Description</label>
                    <textarea id="editProjectTaskDescription" rows="4"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editProjectTaskPriority">Priority</label>
                        <select id="editProjectTaskPriority">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editProjectTaskStatus">Status</label>
                        <select id="editProjectTaskStatus">
                            <option value="todo">To Do</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editProjectTaskDueDate">Due Date</label>
                        <input type="date" id="editProjectTaskDueDate">
                    </div>
                    <div class="form-group">
                        <label for="editProjectTaskDueTime">Due Time</label>
                        <input type="time" id="editProjectTaskDueTime">
                    </div>
                </div>
                <p id="editProjectTaskMessage" class="form-message"></p>
                <div class="modal-actions">
                    <button type="button" id="cancelEditProjectTaskButton" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/app.js"></script>
    <script src="../assets/js/project-details.js"></script>
</body>
</html>
