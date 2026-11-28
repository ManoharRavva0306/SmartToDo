<?php

require_once __DIR__ . '/../../auth/auth_check.php';
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

$user = requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Only POST requests are allowed'
    ]);

    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$taskId = $input['task_id'] ?? null;
$reminderTime = $input['reminder_time'] ?? null;

if (!$taskId) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Task ID is required'
    ]);

    exit;
}

if (!$reminderTime) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Reminder time is required'
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| Verify task belongs to logged-in user
|--------------------------------------------------------------------------
*/

$taskCheck = supabaseRequest(
    'tasks?id=eq.' . urlencode($taskId) .
    '&user_id=eq.' . urlencode($user['id']) .
    '&select=id',
    'GET',
    null,
    getAccessToken()
);

if (!$taskCheck['success'] || empty($taskCheck['data'])) {
    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Task not found'
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| Create reminder
|--------------------------------------------------------------------------
*/

$data = [
    'task_id' => $taskId,
    'user_id' => $user['id'],
    'reminder_time' => $reminderTime,
    'is_sent' => false
];

$result = supabaseRequest(
    'reminders',
    'POST',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to create reminder',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Reminder created successfully',
    'reminder' => $result['data'][0] ?? $result['data']
]);