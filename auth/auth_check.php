<?php

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

/**
 * Get Authorization header in a hosting-compatible way.
 */
function getAuthorizationHeader()
{
    // -------------------------------------------------
    // 1. Standard PHP variable
    // -------------------------------------------------

    if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
        return trim($_SERVER['HTTP_AUTHORIZATION']);
    }

    // -------------------------------------------------
    // 2. REDIRECT_HTTP_AUTHORIZATION
    // -------------------------------------------------

    if (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        return trim($_SERVER['REDIRECT_HTTP_AUTHORIZATION']);
    }

    // -------------------------------------------------
    // 3. Direct Authorization variable
    // -------------------------------------------------

    if (!empty($_SERVER['Authorization'])) {
        return trim($_SERVER['Authorization']);
    }

    // -------------------------------------------------
    // 4. getallheaders() if available
    // -------------------------------------------------

    if (function_exists('getallheaders')) {

        $headers = getallheaders();

        if (is_array($headers)) {

            foreach ($headers as $name => $value) {

                if (strcasecmp($name, 'Authorization') === 0) {
                    return trim($value);
                }
            }
        }
    }

    // -------------------------------------------------
    // 5. apache_request_headers() if available
    // -------------------------------------------------

    if (function_exists('apache_request_headers')) {

        $headers = apache_request_headers();

        if (is_array($headers)) {

            foreach ($headers as $name => $value) {

                if (strcasecmp($name, 'Authorization') === 0) {
                    return trim($value);
                }
            }
        }
    }

    return null;
}


/**
 * Extract Supabase access token.
 */
function getAccessToken()
{
    // -------------------------------------------------
    // FIRST: Authorization header
    // -------------------------------------------------

    $authorization = getAuthorizationHeader();

    if (!empty($authorization)) {

        // Remove "Bearer " from the beginning.
        if (stripos($authorization, 'Bearer ') === 0) {

            $token = trim(
                substr($authorization, 7)
            );

            if (!empty($token)) {
                return $token;
            }
        }

        // In case the header contains only the token.
        if (
            stripos($authorization, 'Bearer') !== 0 &&
            !empty($authorization)
        ) {
            return trim($authorization);
        }
    }

    // -------------------------------------------------
    // SECOND: SmartTodo cookie
    // -------------------------------------------------

    if (
        isset($_COOKIE['smarttodo_access_token']) &&
        !empty($_COOKIE['smarttodo_access_token'])
    ) {

        return trim(
            $_COOKIE['smarttodo_access_token']
        );
    }

    // -------------------------------------------------
    // THIRD: X-Access-Token
    // -------------------------------------------------

    if (
        !empty($_SERVER['HTTP_X_ACCESS_TOKEN'])
    ) {

        return trim(
            $_SERVER['HTTP_X_ACCESS_TOKEN']
        );
    }

    return null;
}


/**
 * Require authenticated Supabase user.
 */
function requireAuth()
{
    $token = getAccessToken();

    // -------------------------------------------------
    // No token
    // -------------------------------------------------

    if (empty($token)) {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Access token required'
        ]);

        exit;
    }

    // -------------------------------------------------
    // Supabase user endpoint
    // -------------------------------------------------

    $url = rtrim(
        SUPABASE_URL,
        '/'
    ) . '/auth/v1/user';

    $ch = curl_init($url);

    curl_setopt_array($ch, [

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_HTTPHEADER => [

            'apikey: ' . SUPABASE_ANON_KEY,

            'Authorization: Bearer ' . $token,

            'Accept: application/json'
        ],

        CURLOPT_HTTPGET => true,

        CURLOPT_SSL_VERIFYPEER => true,

        CURLOPT_SSL_VERIFYHOST => 2,

        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);

    // -------------------------------------------------
    // cURL error
    // -------------------------------------------------

    if ($response === false) {

        $error = curl_error($ch);

        curl_close($ch);

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Authentication request failed',
            'error' => $error
        ]);

        exit;
    }

    // -------------------------------------------------
    // HTTP status
    // -------------------------------------------------

    $status = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    curl_close($ch);

    // -------------------------------------------------
    // Decode Supabase response
    // -------------------------------------------------

    $user = json_decode(
        $response,
        true
    );

    // -------------------------------------------------
    // Invalid / expired token
    // -------------------------------------------------

    if (
        $status !== 200 ||
        !is_array($user) ||
        empty($user['id'])
    ) {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid or expired access token'
        ]);

        exit;
    }

    // -------------------------------------------------
    // Authentication successful
    // -------------------------------------------------

    return $user;
}