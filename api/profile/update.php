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

$data = [];

if (array_key_exists('full_name', $input)) {

    $fullName = trim($input['full_name']);

    if ($fullName === '') {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Full name cannot be empty'
        ]);

        exit;
    }

    $data['full_name'] = $fullName;
}

if (array_key_exists('avatar_url', $input)) {
    $data['avatar_url'] = $input['avatar_url'];
}

if (array_key_exists('timezone', $input)) {
    $data['timezone'] = trim($input['timezone']);
}

if (array_key_exists('theme', $input)) {

    $theme = $input['theme'];

    if (!in_array($theme, ['light', 'dark'], true)) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Theme must be light or dark'
        ]);

        exit;
    }

    $data['theme'] = $theme;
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
    'profiles?id=eq.' . urlencode($user['id']),
    'PATCH',
    $data,
    getAccessToken()
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to update profile',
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
    'message' => 'Profile updated successfully',
    'profile' => $result['data'][0]
]);