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

$reminderId = $input['id'] ?? null;

if (!$reminderId) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Reminder ID is required'
    ]);

    exit;
}

$data = [];

if (array_key_exists('reminder_time', $input)) {

    if (trim($input['reminder_time']) === '') {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Reminder time cannot be empty'
        ]);

        exit;
    }

    $data['reminder_time'] = $input['reminder_time'];
}

if (array_key_exists('is_sent', $input)) {
    $data['is_sent'] = (bool) $input['is_sent'];
}

if (empty($data)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'No fields to update'
    ]);

    exit;
}

$result = supabaseRequest(
    'reminders?id=eq.' . urlencode($reminderId) .
    '&user_id=eq.' . urlencode($user['id']),
    'PATCH',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to update reminder',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

if (empty($result['data'])) {
    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Reminder not found'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Reminder updated successfully',
    'reminder' => $result['data'][0]
]);