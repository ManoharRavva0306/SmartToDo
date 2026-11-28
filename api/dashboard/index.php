<?php

require_once __DIR__ . '/../../auth/auth_check.php';
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

$user = requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Only GET requests are allowed'
    ]);

    exit;
}

$token = getAccessToken();
$userId = urlencode($user['id']);

/*
|--------------------------------------------------------------------------
| Fetch Tasks
|--------------------------------------------------------------------------
*/

$tasksResult = supabaseRequest(
    'tasks?select=*&user_id=eq.' .
    $userId .
    '&order=created_at.desc',
    'GET',
    null,
    $token
);

if (!$tasksResult['success']) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch dashboard tasks'
    ]);

    exit;
}

$tasks = $tasksResult['data'] ?? [];

/*
|--------------------------------------------------------------------------
| Fetch Projects
|--------------------------------------------------------------------------
*/

$projectsResult = supabaseRequest(
    'projects?select=*&user_id=eq.' .
    $userId .
    '&order=created_at.desc',
    'GET',
    null,
    $token
);

$projects = $projectsResult['data'] ?? [];

/*
|--------------------------------------------------------------------------
| Fetch Categories
|--------------------------------------------------------------------------
*/

$categoriesResult = supabaseRequest(
    'categories?select=*&user_id=eq.' .
    $userId .
    '&order=created_at.desc',
    'GET',
    null,
    $token
);

$categories = $categoriesResult['data'] ?? [];

/*
|--------------------------------------------------------------------------
| Fetch Upcoming Reminders
|--------------------------------------------------------------------------
*/

$remindersResult = supabaseRequest(
    'reminders?select=*&user_id=eq.' .
    $userId .
    '&is_sent=eq.false&order=reminder_time.asc',
    'GET',
    null,
    $token
);

$reminders = $remindersResult['data'] ?? [];

/*
|--------------------------------------------------------------------------
| Calculate Task Statistics
|--------------------------------------------------------------------------
*/

$totalTasks = count($tasks);
$completedTasks = 0;
$pendingTasks = 0;
$inProgressTasks = 0;
$highPriorityTasks = 0;

foreach ($tasks as $task) {

    if (($task['status'] ?? '') === 'completed') {
        $completedTasks++;
    }

    if (($task['status'] ?? '') === 'todo') {
        $pendingTasks++;
    }

    if (($task['status'] ?? '') === 'in_progress') {
        $inProgressTasks++;
    }

    if (($task['priority'] ?? '') === 'high') {
        $highPriorityTasks++;
    }
}

/*
|--------------------------------------------------------------------------
| Completion Percentage
|--------------------------------------------------------------------------
*/

$completionPercentage = 0;

if ($totalTasks > 0) {
    $completionPercentage = round(
        ($completedTasks / $totalTasks) * 100,
        2
    );
}

/*
|--------------------------------------------------------------------------
| Upcoming Tasks
|--------------------------------------------------------------------------
*/

$today = date('Y-m-d');

$upcomingTasks = [];

foreach ($tasks as $task) {

    if (
        !empty($task['due_date']) &&
        $task['due_date'] >= $today &&
        ($task['status'] ?? '') !== 'completed'
    ) {
        $upcomingTasks[] = $task;
    }
}

/*
|--------------------------------------------------------------------------
| Dashboard Response
|--------------------------------------------------------------------------
*/

echo json_encode([
    'success' => true,
    'message' => 'Dashboard data fetched successfully',

    'statistics' => [
        'total_tasks' => $totalTasks,
        'completed_tasks' => $completedTasks,
        'pending_tasks' => $pendingTasks,
        'in_progress_tasks' => $inProgressTasks,
        'high_priority_tasks' => $highPriorityTasks,
        'completion_percentage' => $completionPercentage
    ],

    'tasks' => $tasks,

    'upcoming_tasks' => $upcomingTasks,

    'projects' => $projects,

    'categories' => $categories,

    'reminders' => $reminders
]);
