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
$fullName = trim($input['full_name'] ?? '');

if (!$email || !$password || !$fullName) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Name, email and password are required'
    ]);

    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid email address'
    ]);

    exit;
}

if (strlen($password) < 8) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Password must be at least 8 characters'
    ]);

    exit;
}

$result = supabaseAuthRequest(
    'signup',
    'POST',
    [
        'email' => $email,
        'password' => $password,
        'data' => [
            'full_name' => $fullName
        ]
    ]
);

if (!$result['success']) {
    http_response_code($result['status'] ?? 500);

    echo json_encode([
        'success' => false,
        'status' => $result['status'] ?? 0,
        'message' => $result['data']['msg']
            ?? $result['data']['message']
            ?? $result['data']['error_description']
            ?? 'Registration failed',
        'supabase_response' => $result['data']
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Registration successful',
    'data' => $result['data']
]);