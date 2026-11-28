<?php

require_once __DIR__ . '/config.php';


/*
|--------------------------------------------------------------------------
| Supabase Database Request
|--------------------------------------------------------------------------
*/

function supabaseRequest(
    $endpoint,
    $method = 'GET',
    $data = null,
    $accessToken = null
) {
    $url = SUPABASE_URL . '/rest/v1/' . $endpoint;

    return makeSupabaseRequest(
        $url,
        $method,
        $data,
        $accessToken
    );
}


/*
|--------------------------------------------------------------------------
| Supabase Authentication Request
|--------------------------------------------------------------------------
*/

function supabaseAuthRequest(
    $endpoint,
    $method = 'POST',
    $data = null,
    $accessToken = null
) {
    $url = SUPABASE_URL . '/auth/v1/' . $endpoint;

    $headers = [
        'apikey: ' . SUPABASE_ANON_KEY,
        'Content-Type: application/json'
    ];

    if ($accessToken) {
        $headers[] = 'Authorization: Bearer ' . $accessToken;
    } else {
        $headers[] = 'Authorization: Bearer ' . SUPABASE_ANON_KEY;
    }

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CUSTOMREQUEST => $method,

        // Always verify Supabase HTTPS certificates.
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    if ($data !== null) {
        curl_setopt(
            $ch,
            CURLOPT_POSTFIELDS,
            json_encode($data)
        );
    }

    $response = curl_exec($ch);

    if ($response === false) {

        $error = curl_error($ch);

        curl_close($ch);

        return [
            'success' => false,
            'status' => 0,
            'error' => $error,
            'data' => null
        ];
    }

    $status = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    curl_close($ch);

    return [
        'success' => $status >= 200 && $status < 300,
        'status' => $status,
        'data' => json_decode($response, true)
    ];
}


/*
|--------------------------------------------------------------------------
| Generic Supabase Request Handler
|--------------------------------------------------------------------------
*/

function makeSupabaseRequest(
    $url,
    $method,
    $data = null,
    $accessToken = null
) {

    $headers = [
        'apikey: ' . SUPABASE_ANON_KEY,
        'Content-Type: application/json',
        'Prefer: return=representation'
    ];

    /*
    |--------------------------------------------------------------------------
    | Use user's JWT when available.
    | Otherwise use the public Supabase key.
    |--------------------------------------------------------------------------
    */

    if ($accessToken) {
        $headers[] =
            'Authorization: Bearer ' . $accessToken;
    } else {
        $headers[] =
            'Authorization: Bearer ' . SUPABASE_ANON_KEY;
    }

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CUSTOMREQUEST => $method,

        // Always verify Supabase HTTPS certificates.
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    if ($data !== null) {
        curl_setopt(
            $ch,
            CURLOPT_POSTFIELDS,
            json_encode($data)
        );
    }

    $response = curl_exec($ch);

    if ($response === false) {

        $error = curl_error($ch);

        curl_close($ch);

        return [
            'success' => false,
            'status' => 0,
            'error' => $error,
            'data' => null
        ];
    }

    $status = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    curl_close($ch);

    return [
        'success' => $status >= 200 && $status < 300,
        'status' => $status,
        'data' => json_decode($response, true)
    ];
}