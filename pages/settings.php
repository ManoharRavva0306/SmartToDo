<?php
session_start();
$activePage = 'settings.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | SmartTodo</title>
    <script src="../assets/js/theme.js"></script>
    <link rel="stylesheet" href="../assets/css/theme.css?v=2">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=2">
    <link rel="stylesheet" href="../assets/css/settings.css?v=2">
</head>
<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="page-container settings-container">
                <header class="page-header">
                    <div class="page-header-title">
                        <h1>Settings</h1>
                        <p>Manage your profile, timezone, and workspace appearance.</p>
                    </div>
                </header>

                <section class="surface-card settings-section">
                    <div class="card-header">
                        <div class="card-header-text">
                            <h2>Profile</h2>
                            <p>Update how your name and timezone appear across SmartTodo</p>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="profile-layout">
                            <div class="profile-avatar" id="profileAvatar">U</div>
                            <div class="profile-info">
                                <h3 id="profileName">Loading...</h3>
                                <p id="profileEmail">Loading...</p>
                            </div>
                        </div>

                        <form id="profileForm">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="fullName">Full Name</label>
                                    <input type="text" id="fullName" placeholder="Enter your full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="timezone">Timezone</label>
                                    <select id="timezone">
                                        <option value="Asia/Kolkata">Asia/Kolkata (IST)</option>
                                        <option value="Asia/Dubai">Asia/Dubai</option>
                                        <option value="Asia/Singapore">Asia/Singapore</option>
                                        <option value="Europe/London">Europe/London</option>
                                        <option value="America/New_York">America/New_York</option>
                                        <option value="America/Los_Angeles">America/Los_Angeles</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>

                <section class="surface-card settings-section">
                    <div class="card-header">
                        <div class="card-header-text">
                            <h2>Appearance</h2>
                            <p>Choose your preferred interface theme</p>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="theme-options">
                            <label class="theme-option selected" id="lightThemeOption">
                                <input type="radio" name="theme" value="light" id="lightTheme">
                                <div class="theme-preview light" aria-hidden="true">
                                    <div class="preview-sidebar"></div>
                                    <div class="preview-content">
                                        <div class="preview-bar short"></div>
                                        <div class="preview-bar"></div>
                                        <div class="preview-bar"></div>
                                    </div>
                                </div>
                                <div class="theme-option-title">Light</div>
                                <div class="theme-option-description">Bright, clean workspace for daytime focus.</div>
                            </label>

                            <label class="theme-option" id="darkThemeOption">
                                <input type="radio" name="theme" value="dark" id="darkTheme">
                                <div class="theme-preview dark" aria-hidden="true">
                                    <div class="preview-sidebar"></div>
                                    <div class="preview-content">
                                        <div class="preview-bar short"></div>
                                        <div class="preview-bar"></div>
                                        <div class="preview-bar"></div>
                                    </div>
                                </div>
                                <div class="theme-option-title">Dark</div>
                                <div class="theme-option-description">Low-glare palette built for late sessions.</div>
                            </label>
                        </div>
                    </div>
                </section>

                <section class="surface-card settings-section">
                    <div class="card-header">
                        <div class="card-header-text">
                            <h2>Account Information</h2>
                            <p>Read-only details linked to your SmartTodo account</p>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="account-row">
                            <span class="account-label">Email Address</span>
                            <span class="account-value" id="accountEmail">Loading...</span>
                        </div>
                        <div class="account-row">
                            <span class="account-label">User ID</span>
                            <div class="account-value-wrap">
                                <span class="account-value" id="accountId">Loading...</span>
                                <button type="button" id="copyUserIdBtn" class="btn btn-secondary btn-sm">Copy</button>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="save-area">
                    <span id="settingsMessage" class="form-message"></span>
                    <button type="button" id="saveSettingsBtn" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/app.js"></script>
    <script src="../assets/js/settings.js"></script>
</body>
</html>
