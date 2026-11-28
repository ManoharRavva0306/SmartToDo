<?php

require_once __DIR__ . '/../config/database.php';

echo json_encode([
    'success' => true,
    'message' => 'SmartTodo API is running',
    'status' => 'online'
]);