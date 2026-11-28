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

$notificationId = $input['id'] ?? null;

if (!$notificationId) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Notification ID is required'
    ]);

    exit;
}

$data = [
    'is_read' => true
];

$result = supabaseRequest(
    'notifications?id=eq.' . urlencode($notificationId) .
    '&user_id=eq.' . urlencode($user['id']),
    'PATCH',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to mark notification as read',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

if (empty($result['data'])) {
    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Notification not found'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Notification marked as read',
    'notification' => $result['data'][0]
]);