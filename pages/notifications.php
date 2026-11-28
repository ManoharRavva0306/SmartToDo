<?php
session_start();
$activePage = 'notifications.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | SmartTodo</title>
    <script src="../assets/js/theme.js"></script>
    <link rel="stylesheet" href="../assets/css/theme.css?v=2">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=2">
    <link rel="stylesheet" href="../assets/css/notifications.css?v=2">
</head>
<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="page-container">
                <header class="page-header">
                    <div class="page-header-title">
                        <h1>Notifications</h1>
                        <p>Stay updated with reminders, tasks, and workspace activity.</p>
                    </div>
                    <div class="header-actions">
                        <button type="button" id="markAllReadBtn" class="btn btn-secondary" style="display:none;">
                            Mark all read
                        </button>
                        <button type="button" id="refreshNotificationsBtn" class="btn btn-primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="23 4 23 10 17 10"></polyline>
                                <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                            </svg>
                            <span>Refresh</span>
                        </button>
                    </div>
                </header>

                <section class="notification-summary">
                    <div class="stat-card">
                        <div class="stat-icon total" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                        </div>
                        <div class="stat-body">
                            <p class="stat-label">Total Notifications</p>
                            <h2 class="stat-value" id="totalNotifications">0</h2>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon progress" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </div>
                        <div class="stat-body">
                            <p class="stat-label">Unread</p>
                            <h2 class="stat-value" id="unreadNotifications">0</h2>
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
                            <p class="stat-label">Read</p>
                            <h2 class="stat-value" id="readNotifications">0</h2>
                        </div>
                    </div>
                </section>

                <section class="surface-card">
                    <div class="card-header">
                        <div class="card-header-text">
                            <h2>Recent Activity</h2>
                            <p id="notificationCount">0 notifications</p>
                        </div>
                        <div class="filter-tabs" role="tablist">
                            <button type="button" class="filter-tab active" data-filter="all">All</button>
                            <button type="button" class="filter-tab" data-filter="unread">Unread</button>
                            <button type="button" class="filter-tab" data-filter="read">Read</button>
                        </div>
                    </div>
                    <div id="notificationList" class="notification-list">
                        <div class="empty-state">
                            <p>Loading notifications...</p>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="../assets/js/app.js"></script>
    <script src="../assets/js/notifications.js"></script>
</body>
</html>
