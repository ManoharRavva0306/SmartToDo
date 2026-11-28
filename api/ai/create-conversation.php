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

$input = json_decode(
    file_get_contents('php://input'),
    true
);

$title = trim(
    $input['title'] ?? 'New Conversation'
);

if ($title === '') {
    $title = 'New Conversation';
}

$data = [
    'user_id' => $user['id'],
    'title' => $title
];

$result = supabaseRequest(
    'ai_conversations',
    'POST',
    $data,
    getAccessToken()
);

if (!$result['success']) {

    http_response_code(
        $result['status'] ?? 500
    );

    echo json_encode([
        'success' => false,
        'message' => 'Failed to create conversation',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Conversation created successfully',
    'conversation' => $result['data'][0] ?? $result['data']
]);