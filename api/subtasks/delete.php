<?php

require_once __DIR__ . '/../../auth/auth_check.php';
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

$user = requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Only DELETE requests are allowed'
    ]);

    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$subtaskId = $input['id'] ?? null;

if (!$subtaskId) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Subtask ID is required'
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| Find subtask
|--------------------------------------------------------------------------
*/

$subtaskCheck = supabaseRequest(
    'subtasks?id=eq.' . urlencode($subtaskId) .
    '&select=id,task_id',
    'GET',
    null,
    getAccessToken()
);

if (!$subtaskCheck['success'] || empty($subtaskCheck['data'])) {
    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Subtask not found'
    ]);

    exit;
}

$taskId = $subtaskCheck['data'][0]['task_id'];

/*
|--------------------------------------------------------------------------
| Verify parent task belongs to user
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
        'message' => 'Subtask not found'
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| Delete subtask
|--------------------------------------------------------------------------
*/

$result = supabaseRequest(
    'subtasks?id=eq.' . urlencode($subtaskId),
    'DELETE',
    null,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete subtask',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Subtask deleted successfully'
]);