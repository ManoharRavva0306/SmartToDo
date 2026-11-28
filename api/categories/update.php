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

$categoryId = $input['id'] ?? null;

if (!$categoryId) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Category ID is required'
    ]);

    exit;
}

$data = [];

if (array_key_exists('name', $input)) {

    $name = trim($input['name']);

    if ($name === '') {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Category name cannot be empty'
        ]);

        exit;
    }

    $data['name'] = $name;
}

if (array_key_exists('icon', $input)) {
    $data['icon'] = trim($input['icon']);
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
    'categories?id=eq.' . urlencode($categoryId) .
    '&user_id=eq.' . urlencode($user['id']),
    'PATCH',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to update category',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

if (empty($result['data'])) {
    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Category not found'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Category updated successfully',
    'category' => $result['data'][0]
]);