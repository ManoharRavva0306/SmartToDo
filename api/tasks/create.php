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


$input = json_decode(
    file_get_contents('php://input'),
    true
);


$title = trim(
    $input['title'] ?? ''
);


if ($title === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Task title is required'
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| PROJECT ID
|--------------------------------------------------------------------------
*/

$projectId = $input['project_id'] ?? null;

if ($projectId !== null && $projectId !== '') {

    $projectId = (int) $projectId;

    if ($projectId <= 0) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid project ID'
        ]);

        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Verify project belongs to logged-in user
    |--------------------------------------------------------------------------
    */

    $projectCheck = supabaseRequest(
        'projects?id=eq.' . urlencode($projectId) .
        '&user_id=eq.' . urlencode($user['id']) .
        '&select=id',
        'GET',
        null,
        getAccessToken()
    );

    if (
        !$projectCheck['success'] ||
        empty($projectCheck['data'])
    ) {

        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'Project not found'
        ]);

        exit;
    }
}


/*
|--------------------------------------------------------------------------
| BUILD TASK DATA
|--------------------------------------------------------------------------
*/

$data = [

    'user_id' => $user['id'],

    'title' => $title,

    'description' =>
        $input['description'] ?? null,

    'status' =>
        $input['status'] ?? 'todo',

    'priority' =>
        $input['priority'] ?? 'medium',

    'due_date' =>
        $input['due_date'] ?? null,

    'due_time' =>
        $input['due_time'] ?? null,

    'reminder_minutes' =>
        $input['reminder_minutes'] ?? null

];


/*
|--------------------------------------------------------------------------
| ATTACH TASK TO PROJECT
|--------------------------------------------------------------------------
*/

if ($projectId !== null && $projectId !== '') {

    $data['project_id'] =
        (int) $projectId;
}


/*
|--------------------------------------------------------------------------
| CREATE TASK
|--------------------------------------------------------------------------
*/

$result = supabaseRequest(
    'tasks',
    'POST',
    $data,
    getAccessToken()
);


/*
|--------------------------------------------------------------------------
| HANDLE ERROR
|--------------------------------------------------------------------------
*/

if (!$result['success']) {

    http_response_code(
        $result['status'] ?? 500
    );

    echo json_encode([
        'success' => false,
        'message' => 'Failed to create task',
        'error' => $result['data'] ?? null
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

echo json_encode([

    'success' => true,

    'message' =>
        'Task created successfully',

    'task' =>
        $result['data'][0]
        ?? $result['data']

]);