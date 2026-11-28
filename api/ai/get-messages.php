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

$conversationId =
    $_GET['conversation_id'] ?? null;

if (!$conversationId) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Conversation ID is required'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Verify conversation belongs to current user
|--------------------------------------------------------------------------
*/

$conversationResult = supabaseRequest(
    'ai_conversations' .
    '?id=eq.' . urlencode($conversationId) .
    '&user_id=eq.' . urlencode($user['id']) .
    '&select=id,title',
    'GET',
    null,
    getAccessToken()
);

if (
    !$conversationResult['success'] ||
    empty($conversationResult['data'])
) {

    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Conversation not found'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Fetch messages
|--------------------------------------------------------------------------
*/

$result = supabaseRequest(
    'ai_messages' .
    '?conversation_id=eq.' . urlencode($conversationId) .
    '&order=created_at.asc',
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
        'message' => 'Failed to fetch messages',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Messages fetched successfully',
    'conversation' =>
        $conversationResult['data'][0],
    'messages' =>
        $result['data'] ?? []
]);