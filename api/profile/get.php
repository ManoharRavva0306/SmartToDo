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
    'profiles?id=eq.' . urlencode($user['id']) .
    '&select=*',
    'GET',
    null,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch profile',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

if (empty($result['data'])) {
    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Profile not found'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Profile fetched successfully',
    'profile' => $result['data'][0]
]);