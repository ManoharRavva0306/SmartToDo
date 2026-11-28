<?php

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Only POST requests are allowed'
    ]);

    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (!$email || !$password) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Email and password are required'
    ]);

    exit;
}

$result = supabaseAuthRequest(
    'token?grant_type=password',
    'POST',
    [
        'email' => $email,
        'password' => $password
    ]
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'message' => $result['data']['msg']
            ?? $result['data']['message']
            ?? 'Login failed'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Login successful',
    'access_token' => $result['data']['access_token'],
    'refresh_token' => $result['data']['refresh_token'],
    'expires_in' => $result['data']['expires_in'],
    'user' => $result['data']['user']
]);