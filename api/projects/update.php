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

$projectId = $input['id'] ?? null;

if (!$projectId) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Project ID is required'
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
            'message' => 'Project name cannot be empty'
        ]);

        exit;
    }

    $data['name'] = $name;
}

if (array_key_exists('description', $input)) {
    $data['description'] =
        trim($input['description']) !== ''
        ? trim($input['description'])
        : null;
}

if (empty($data)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'No fields to update'
    ]);

    exit;
}

$data['updated_at'] = date('c');

$result = supabaseRequest(
    'projects?id=eq.' . urlencode($projectId) .
    '&user_id=eq.' . urlencode($user['id']),
    'PATCH',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to update project',
        'error' => $result['data'] ?? null
    ]);

    exit;
}

if (empty($result['data'])) {
    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Project not found'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Project updated successfully',
    'project' => $result['data'][0]
]);