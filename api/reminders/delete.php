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

$reminderId = $input['id'] ?? null;

if (!$reminderId) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Reminder ID is required'
    ]);

    exit;
}

$result = supabaseRequest(
    'reminders?id=eq.' . urlencode($reminderId) .
    '&user_id=eq.' . urlencode($user['id']),
    'DELETE',
    null,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete reminder',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Reminder deleted successfully'
]);