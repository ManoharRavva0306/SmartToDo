<?php

require_once __DIR__ . '/../../auth/auth_check.php';
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

$user = requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Only PATCH requests are allowed'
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
| Find subtask and verify parent task ownership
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
| Fields to update
|--------------------------------------------------------------------------
*/

$data = [];

if (array_key_exists('title', $input)) {

    $title = trim($input['title']);

    if ($title === '') {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Subtask title cannot be empty'
        ]);

        exit;
    }

    $data['title'] = $title;
}

if (array_key_exists('is_completed', $input)) {
    $data['is_completed'] = (bool) $input['is_completed'];
}

if (empty($data)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'No fields to update'
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| Update subtask
|--------------------------------------------------------------------------
*/

$result = supabaseRequest(
    'subtasks?id=eq.' . urlencode($subtaskId),
    'PATCH',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to update subtask',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

if (empty($result['data'])) {
    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Subtask not found'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Subtask updated successfully',
    'subtask' => $result['data'][0]
]);