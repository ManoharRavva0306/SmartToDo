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

$title = trim($input['title'] ?? '');
$message = trim($input['message'] ?? '');
$type = trim($input['type'] ?? 'general');

if ($title === '') {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Notification title is required'
    ]);

    exit;
}

if ($message === '') {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Notification message is required'
    ]);

    exit;
}

$data = [
    'user_id' => $user['id'],
    'title' => $title,
    'message' => $message,
    'type' => $type,
    'is_read' => false
];

$result = supabaseRequest(
    'notifications',
    'POST',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to create notification',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Notification created successfully',
    'notification' => $result['data'][0] ?? $result['data']
]);