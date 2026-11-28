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

$result = supabaseRequest(
    'ai_conversations' .
    '?user_id=eq.' . urlencode($user['id']) .
    '&order=updated_at.desc',
    'GET',
    null,
    getAccessToken()
);

if (!$result['success']) {

    http_response_code(
        $result['status'] ?? 500
    );

    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch conversations',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Conversations fetched successfully',
    'conversations' => $result['data'] ?? []
]);