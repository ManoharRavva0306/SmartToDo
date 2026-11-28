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

$name = trim($input['name'] ?? '');
$icon = trim($input['icon'] ?? '');

if ($name === '') {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Category name is required'
    ]);

    exit;
}

$data = [
    'user_id' => $user['id'],
    'name' => $name,
    'icon' => $icon !== '' ? $icon : null
];

$result = supabaseRequest(
    'categories',
    'POST',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to create category',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Category created successfully',
    'category' => $result['data'][0] ?? $result['data']
]);