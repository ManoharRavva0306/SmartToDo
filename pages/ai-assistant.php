<?php
session_start();
$activePage = 'ai-assistant.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant | SmartTodo</title>
    <script src="../assets/js/theme.js"></script>
    <link rel="stylesheet" href="../assets/css/theme.css?v=2">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=2">
    <link rel="stylesheet" href="../assets/css/ai-assistant.css?v=2">
</head>
<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="ai-page">
                <header class="ai-header">
                    <div class="ai-header-left">
                        <div class="ai-header-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2a4 4 0 0 1 4 4v1h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2v2a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-2H6a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h2V6a4 4 0 0 1 4-4z"></path>
                                <circle cx="9.5" cy="12" r="1"></circle>
                                <circle cx="14.5" cy="12" r="1"></circle>
                            </svg>
                        </div>
                        <div>
                            <h1>AI Assistant</h1>
                            <p>Ask questions about your tasks, projects, and priorities</p>
                        </div>
                    </div>
                    <div class="ai-header-actions">
                        <button type="button" id="historyToggleBtn" class="btn btn-secondary history-toggle-btn">History</button>
                        <button type="button" id="newChatBtn" class="btn btn-primary">+ New Chat</button>
                    </div>
                </header>

                <div class="ai-main">
                    <aside class="conversation-sidebar" id="conversationSidebar">
                        <div class="conversation-sidebar-header">
                            <span class="conversation-title">Conversations</span>
                        </div>
                        <div class="conversation-list" id="conversationList">
                            <div class="conversation-empty">No conversations yet</div>
                        </div>
                    </aside>

                    <section class="chat-area">
                        <div class="chat-messages" id="chatMessages">
                            <div class="ai-welcome" id="aiWelcome">
                                <div class="ai-welcome-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 2a4 4 0 0 1 4 4v1h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2v2a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-2H6a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h2V6a4 4 0 0 1 4-4z"></path>
                                        <circle cx="9.5" cy="12" r="1"></circle>
                                        <circle cx="14.5" cy="12" r="1"></circle>
                                    </svg>
                                </div>
                                <h2>How can I help you today?</h2>
                                <p>
                                    I can inspect your SmartTodo tasks, deadlines, and projects to help you
                                    prioritize, break down big goals, and plan your day.
                                </p>

                                <div class="ai-suggestions">
                                    <button type="button" class="suggestion-card" data-prompt="What tasks should I focus on today?">
                                        <div class="suggestion-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                                        </div>
                                        <strong>Plan my day</strong>
                                        <span>Highlight the most urgent tasks to tackle today.</span>
                                    </button>

                                    <button type="button" class="suggestion-card" data-prompt="Break my current project into smaller actionable tasks.">
                                        <div class="suggestion-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                                        </div>
                                        <strong>Break down a project</strong>
                                        <span>Turn a larger goal into clear next steps.</span>
                                    </button>

                                    <button type="button" class="suggestion-card" data-prompt="Which of my open tasks should I prioritize first?">
                                        <div class="suggestion-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="4"></circle></svg>
                                        </div>
                                        <strong>Prioritize tasks</strong>
                                        <span>Rank tasks based on priority and due dates.</span>
                                    </button>

                                    <button type="button" class="suggestion-card" data-prompt="Summarize my upcoming deadlines for this week.">
                                        <div class="suggestion-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        </div>
                                        <strong>Weekly overview</strong>
                                        <span>See what's coming due across your schedule.</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="chat-input-area">
                            <div class="chat-input-wrapper">
                                <textarea id="aiInput" placeholder="Ask SmartTodo AI anything..." rows="1"></textarea>
                                <button type="button" id="sendAiBtn" title="Send message" aria-label="Send message">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="22" y1="2" x2="11" y2="13"></line>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                    </svg>
                                </button>
                            </div>
                            <div class="ai-disclaimer">SmartTodo AI uses your live workspace data. Verify critical dates and details.</div>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/app.js"></script>
    <script src="../assets/js/ai-assistant.js"></script>
</body>
</html>
