<?php

require_once __DIR__ . '/../../auth/auth_check.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/gemini.php';

header('Content-Type: application/json');

date_default_timezone_set('Asia/Kolkata');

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

$conversationId =
    $input['conversation_id'] ?? null;

$message =
    trim($input['message'] ?? '');

if (!$conversationId) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Conversation ID is required'
    ]);

    exit;
}

if ($message === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Message cannot be empty'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Verify conversation ownership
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
| Save user message
|--------------------------------------------------------------------------
*/

$userMessageResult = supabaseRequest(
    'ai_messages',
    'POST',
    [
        'conversation_id' => (int) $conversationId,
        'role' => 'user',
        'message' => $message
    ],
    getAccessToken()
);

if (!$userMessageResult['success']) {

    http_response_code(
        $userMessageResult['status'] ?? 500
    );

    echo json_encode([
        'success' => false,
        'message' => 'Failed to save user message',
        'error' => $userMessageResult['data'] ?? null
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Load conversation history
|--------------------------------------------------------------------------
*/

$messagesResult = supabaseRequest(
    'ai_messages' .
    '?conversation_id=eq.' .
    urlencode($conversationId) .
    '&order=created_at.asc',
    'GET',
    null,
    getAccessToken()
);

if (!$messagesResult['success']) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to load conversation history'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Load user's tasks
|--------------------------------------------------------------------------
*/

$tasksResult = supabaseRequest(
    'tasks' .
    '?user_id=eq.' .
    urlencode($user['id']) .
    '&select=id,title,description,status,priority,due_date,due_time,project_id,category_id' .
    '&order=due_date.asc.nullslast,priority.desc',
    'GET',
    null,
    getAccessToken()
);

$tasks = [];

if ($tasksResult['success']) {
    $tasks = $tasksResult['data'] ?? [];
}


/*
|--------------------------------------------------------------------------
| Load user's projects
|--------------------------------------------------------------------------
*/

$projectsResult = supabaseRequest(
    'projects' .
    '?user_id=eq.' .
    urlencode($user['id']) .
    '&select=id,name,description' .
    '&order=name.asc',
    'GET',
    null,
    getAccessToken()
);

$projects = [];

if ($projectsResult['success']) {
    $projects = $projectsResult['data'] ?? [];
}


/*
|--------------------------------------------------------------------------
| Load user's categories
|--------------------------------------------------------------------------
*/

$categoriesResult = supabaseRequest(
    'categories' .
    '?user_id=eq.' .
    urlencode($user['id']) .
    '&select=id,name,icon' .
    '&order=name.asc',
    'GET',
    null,
    getAccessToken()
);

$categories = [];

if ($categoriesResult['success']) {
    $categories = $categoriesResult['data'] ?? [];
}


/*
|--------------------------------------------------------------------------
| Create project lookup
|--------------------------------------------------------------------------
*/

$projectLookup = [];

foreach ($projects as $project) {

    $projectLookup[
        (string) $project['id']
    ] =
        $project['name'] ?? 'Unnamed Project';
}


/*
|--------------------------------------------------------------------------
| Create category lookup
|--------------------------------------------------------------------------
*/

$categoryLookup = [];

foreach ($categories as $category) {

    $categoryLookup[
        (string) $category['id']
    ] =
        $category['name'] ?? 'Unnamed Category';
}


/*
|--------------------------------------------------------------------------
| Build SmartTodo context
|--------------------------------------------------------------------------
*/

$today = date('Y-m-d');

$smartTodoContext =
    "SMARTTODO USER DATA\n" .
    "===================\n\n" .

    "Current date: " .
    $today .
    "\n\n";


/*
|--------------------------------------------------------------------------
| Tasks context
|--------------------------------------------------------------------------
*/

$smartTodoContext .=
    "TASKS\n" .
    "-----\n";

if (empty($tasks)) {

    $smartTodoContext .=
        "No tasks currently exist.\n\n";

} else {

    foreach ($tasks as $task) {

        $taskId =
            $task['id'] ?? '';

        $title =
            $task['title'] ?? '';

        $status =
            $task['status'] ?? 'todo';

        $priority =
            $task['priority'] ?? 'medium';

        $dueDate =
            $task['due_date'] ?? 'No due date';

        $dueTime =
            $task['due_time'] ?? '';

        $projectId =
            $task['project_id'] ?? null;

        $categoryId =
            $task['category_id'] ?? null;

        $projectName =
            $projectId !== null
                ? (
                    $projectLookup[
                        (string) $projectId
                    ] ?? 'Unknown Project'
                )
                : 'No project';

        $categoryName =
            $categoryId !== null
                ? (
                    $categoryLookup[
                        (string) $categoryId
                    ] ?? 'Unknown Category'
                )
                : 'No category';

        $smartTodoContext .=
            "Task ID: {$taskId}\n" .
            "Title: {$title}\n" .
            "Status: {$status}\n" .
            "Priority: {$priority}\n" .
            "Due date: {$dueDate}\n" .
            "Due time: " .
            (
                $dueTime !== ''
                    ? $dueTime
                    : 'No due time'
            ) .
            "\n" .
            "Project: {$projectName}\n" .
            "Category: {$categoryName}\n" .
            "\n";
    }
}


/*
|--------------------------------------------------------------------------
| Projects context
|--------------------------------------------------------------------------
*/

$smartTodoContext .=
    "\nPROJECTS\n" .
    "--------\n";

if (empty($projects)) {

    $smartTodoContext .=
        "No projects currently exist.\n";

} else {

    foreach ($projects as $project) {

        $projectName =
            $project['name'] ?? 'Unnamed Project';

        $projectDescription =
            trim(
                $project['description'] ?? ''
            );

        $smartTodoContext .=
            "Project: {$projectName}\n";

        if ($projectDescription !== '') {

            $smartTodoContext .=
                "Description: " .
                $projectDescription .
                "\n";
        }

        $smartTodoContext .= "\n";
    }
}


/*
|--------------------------------------------------------------------------
| Categories context
|--------------------------------------------------------------------------
*/

$smartTodoContext .=
    "\nCATEGORIES\n" .
    "----------\n";

if (empty($categories)) {

    $smartTodoContext .=
        "No categories currently exist.\n";

} else {

    foreach ($categories as $category) {

        $smartTodoContext .=
            "- " .
            ($category['name'] ?? 'Unnamed') .
            "\n";
    }
}


/*
|--------------------------------------------------------------------------
| Build conversation history
|--------------------------------------------------------------------------
*/

$conversationText = '';

foreach (
    ($messagesResult['data'] ?? [])
    as $chatMessage
) {

    $role =
        $chatMessage['role'] ?? '';

    $text =
        trim(
            $chatMessage['message'] ?? ''
        );

    if ($text === '') {
        continue;
    }

    if ($role === 'user') {

        $conversationText .=
            "User: " .
            $text .
            "\n\n";

    } elseif ($role === 'assistant') {

        $conversationText .=
            "SmartTodo AI: " .
            $text .
            "\n\n";
    }
}


/*
|--------------------------------------------------------------------------
| AI instructions
|--------------------------------------------------------------------------
*/

$prompt =
    "You are SmartTodo AI, an intelligent " .
    "productivity assistant built into the SmartTodo application.\n\n" .

    "You have access to the user's SmartTodo data " .
    "provided below.\n\n" .

    "IMPORTANT RULES:\n" .
    "1. Use the provided SmartTodo data when answering questions " .
    "about the user's tasks, projects, priorities, due dates, " .
    "categories, or productivity.\n" .

    "2. Never say that you cannot access the user's tasks or " .
    "account data when the required information is present below.\n" .

    "3. If the requested information does not exist in the data, " .
    "say that it is not currently available.\n" .

    "4. Do not invent tasks, projects, deadlines, or priorities.\n" .

    "5. For 'what should I focus on today', consider:\n" .
    "- High priority tasks\n" .
    "- Overdue tasks\n" .
    "- Tasks due today\n" .
    "- Tasks currently in progress\n" .
    "- Upcoming deadlines\n" .

    "6. Give practical and concise answers.\n" .

    "7. Do not claim that you changed SmartTodo data unless " .
    "the application actually performs that action.\n\n" .

    "TODAY:\n" .
    $today .
    "\n\n" .

    $smartTodoContext .

    "\n\nCONVERSATION HISTORY\n" .
    "====================\n\n" .

    $conversationText;


/*
|--------------------------------------------------------------------------
| Gemini request
|--------------------------------------------------------------------------
*/

$payload = [

    'model' => GEMINI_MODEL,

    'input' => $prompt

];

$url =
    'https://generativelanguage.googleapis.com/v1beta/interactions';


$ch = curl_init($url);

curl_setopt_array(
    $ch,
    [

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_POST => true,

        CURLOPT_HTTPHEADER => [

            'Content-Type: application/json',

            'x-goog-api-key: ' .
                GEMINI_API_KEY
        ],

        CURLOPT_POSTFIELDS =>
            json_encode($payload),

        CURLOPT_TIMEOUT => 90,

        CURLOPT_SSL_VERIFYPEER => true,

        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]
);


$geminiResponse =
    curl_exec($ch);

$curlError =
    curl_error($ch);

$httpCode =
    curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

curl_close($ch);


/*
|--------------------------------------------------------------------------
| Connection error
|--------------------------------------------------------------------------
*/

if ($geminiResponse === false) {

    http_response_code(500);

    echo json_encode([

        'success' => false,

        'message' =>
            'Unable to connect to Gemini',

        'error' =>
            $curlError
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Decode response
|--------------------------------------------------------------------------
*/

$geminiData =
    json_decode(
        $geminiResponse,
        true
    );


/*
|--------------------------------------------------------------------------
| Gemini API error
|--------------------------------------------------------------------------
*/

if (
    $httpCode < 200 ||
    $httpCode >= 300
) {

    http_response_code($httpCode);

    echo json_encode([

        'success' => false,

        'message' =>
            'Gemini request failed',

        'error' =>
            $geminiData
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Extract Gemini response
|--------------------------------------------------------------------------
*/

$assistantMessage = '';

if (
    isset($geminiData['steps']) &&
    is_array($geminiData['steps'])
) {

    foreach (
        $geminiData['steps']
        as $step
    ) {

        if (
            ($step['type'] ?? '') !==
            'model_output'
        ) {
            continue;
        }

        foreach (
            ($step['content'] ?? [])
            as $content
        ) {

            if (
                ($content['type'] ?? '') ===
                'text'
            ) {

                $assistantMessage .=
                    $content['text'] ?? '';
            }
        }
    }
}


$assistantMessage =
    trim($assistantMessage);


/*
|--------------------------------------------------------------------------
| Empty response
|--------------------------------------------------------------------------
*/

if ($assistantMessage === '') {

    http_response_code(500);

    echo json_encode([

        'success' => false,

        'message' =>
            'Gemini returned an empty response',

        'raw_response' =>
            $geminiData
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Save assistant response
|--------------------------------------------------------------------------
*/

$assistantSaveResult = supabaseRequest(
    'ai_messages',
    'POST',
    [
        'conversation_id' => (int) $conversationId,
        'role' => 'assistant',
        'message' => $assistantMessage
    ],
    getAccessToken()
);

if (!$assistantSaveResult['success']) {

    http_response_code(500);

    echo json_encode([

        'success' => false,

        'message' =>
            'AI responded, but saving the response failed',

        'assistant_message' =>
            $assistantMessage
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Update conversation timestamp
|--------------------------------------------------------------------------
*/

supabaseRequest(

    'ai_conversations' .
    '?id=eq.' .
    urlencode($conversationId) .
    '&user_id=eq.' .
    urlencode($user['id']),

    'PATCH',

    [
        'updated_at' => date('c')
    ],

    getAccessToken()
);


/*
|--------------------------------------------------------------------------
| Success
|--------------------------------------------------------------------------
*/

echo json_encode([

    'success' => true,

    'message' =>
        'Gemini response generated successfully',

    'conversation_id' =>
        (int) $conversationId,

    'user_message' =>
        $message,

    'assistant_message' =>
        $assistantMessage
]);