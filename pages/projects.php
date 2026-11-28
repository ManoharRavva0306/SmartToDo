<?php
session_start();
$activePage = 'projects.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | SmartTodo</title>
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
                        <h1>Projects</h1>
                        <p id="projectsSubtitle">Group related tasks together and track progress.</p>
                    </div>
                    <div class="header-actions">
                        <div class="search-field">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" id="projectSearch" class="control-input" placeholder="Search projects...">
                        </div>
                        <button type="button" id="addProjectButton" class="btn btn-primary">+ New Project</button>
                    </div>
                </header>

                <section id="projectsGrid" class="projects-grid">
                    <div class="empty-state">
                        <p>Loading projects...</p>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <div id="projectModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <h2 id="projectModalTitle">New Project</h2>
                    <p>Create and organize your workspace into clear projects.</p>
                </div>
                <button type="button" id="closeProjectModal" class="close-modal" aria-label="Close">×</button>
            </div>
            <form id="projectForm">
                <input type="hidden" id="projectId">
                <div class="form-group">
                    <label for="projectName">Project Name</label>
                    <input type="text" id="projectName" placeholder="e.g. Website Redesign" required>
                </div>
                <div class="form-group">
                    <label for="projectDescription">Description</label>
                    <textarea id="projectDescription" rows="4" placeholder="Describe the goal or scope of this project..."></textarea>
                </div>
                <p id="projectMessage" class="form-message"></p>
                <div class="modal-actions">
                    <button type="button" id="cancelProjectButton" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Project</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/app.js"></script>
    <script src="../assets/js/projects.js"></script>
</body>
</html>
