# SmartTodo

SmartTodo is a full-stack task manager and AI productivity app that helps you keep your daily work organized in one place. You can manage tasks and subtasks, group them into projects and categories, track deadlines on a calendar, get reminders, and chat with a built-in AI assistant that knows your current workload.

## Live Demo

Try it out here: **[SmartTodo Live App](https://smarttodo-egxi.onrender.com)**

- API Health Check: [`https://smarttodo-egxi.onrender.com/api/health.php`](https://smarttodo-egxi.onrender.com/api/health.php)

---

## What You Can Do

- **Manage Tasks & Subtasks:** Add tasks, break big goals into smaller subtasks, update details, and mark them complete.
- **Organize with Projects & Categories:** Group related tasks under projects and custom categories, with a dedicated view for each project.
- **Calendar & Reminders:** See your schedule in a calendar view and set reminders so nothing slips through the cracks.
- **Chat with the AI Assistant:** Powered by Google Gemini, the assistant saves your conversation history and uses your real tasks, projects, and categories to give helpful answers.
- **Stay Updated:** Built-in notifications page to view and manage alerts.
- **Personalize Your Workspace:** Switch between Light and Dark mode and update your profile in Settings.

---

## Built With

- **Frontend:** HTML, CSS, and Vanilla JavaScript
- **Backend:** PHP 8.4 (Apache)
- **Database & Login:** Supabase (Auth + Database)
- **AI Assistant:** Google Gemini API
- **Hosting:** Docker on Render

---

## Project Layout

```text
SmartToDo/
├── api/
│   ├── ai/                 # AI conversations & Gemini chat endpoints
│   ├── categories/         # Category CRUD endpoints
│   ├── dashboard/          # Aggregated dashboard endpoint
│   ├── notifications/      # Notification CRUD & read status endpoints
│   ├── profile/            # Profile fetch & update endpoints
│   ├── projects/           # Project CRUD endpoints
│   ├── reminders/          # Reminder CRUD endpoints
│   ├── subtasks/           # Subtask CRUD endpoints
│   ├── tasks/              # Task CRUD & completion endpoints
│   └── health.php          # API health check endpoint
├── assets/
│   ├── css/                # Global design tokens (theme.css) & page styles
│   ├── js/                 # Frontend controllers, theme toggle & utilities
│   └── video/              # Media assets
├── auth/
│   ├── auth_check.php      # Token extraction & Supabase JWT validation
│   ├── login.php           # Sign-in endpoint
│   └── register.php        # Sign-up endpoint
├── config/
│   ├── database.php        # Supabase REST & Auth cURL helpers
│   ├── config.php          # Local Supabase credentials (gitignored)
│   └── gemini.php          # Local Gemini API configuration (gitignored)
├── includes/
│   └── sidebar.php         # Shared navigation sidebar & mobile header
├── pages/                  # UI pages (login, register, dashboard, tasks, etc.)
├── .gitignore
├── composer.json
├── Dockerfile
└── index.php               # Redirects to pages/login.php
```

---

## Running Locally

If you want to run this project on your own computer:

### 1. What you need
- PHP 8.x (with `curl` and `openssl` enabled)
- A Supabase account/project
- A Google Gemini API key

### 2. Clone the repo

```bash
git clone https://github.com/ManoharRavva0306/SmartToDo.git
cd SmartToDo
```

### 3. Add your config files

Because API keys should never be pushed to GitHub, `config/config.php` and `config/gemini.php` are ignored by Git. Create both inside the `config/` folder:

**`config/config.php`**
```php
<?php

define('SUPABASE_URL', 'https://your-project-id.supabase.co');
define('SUPABASE_ANON_KEY', 'your-supabase-anon-key');
```

**`config/gemini.php`**
```php
<?php

define('GEMINI_API_KEY', 'your-gemini-api-key');
define('GEMINI_MODEL', 'your-gemini-model');
```

### 4. Start the local server

```bash
php -S 127.0.0.1:8000
```

Then open `http://127.0.0.1:8000` in your browser.

---

## Deploying on Render

This project includes a `Dockerfile` ready for Render:

1. Create a new **Web Service** on Render and connect this GitHub repo.
2. Choose **Docker** as the runtime.
3. Go to **Environment → Secret Files** and add:
   - `config.php` (your Supabase URL and anon key)
   - `gemini.php` (your Gemini API key and model)
4. Deploy the service. The container automatically places your secret files into `/var/www/html/config/`, sets Apache permissions, and starts the app.
