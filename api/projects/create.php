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
$description = trim($input['description'] ?? '');

if ($name === '') {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Project name is required'
    ]);

    exit;
}

$data = [
    'user_id' => $user['id'],
    'name' => $name,
    'description' => $description !== '' ? $description : null
];

$result = supabaseRequest(
    'projects',
    'POST',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to create project',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Project created successfully',
    'project' => $result['data'][0] ?? $result['data']
]);
