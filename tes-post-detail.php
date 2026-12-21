<?php

$url = 'https://commodity-bony-common.ngrok-free.dev/api/auth/login';

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Accept: application/json',
        'ngrok-skip-browser-warning: true',
        'Connection: close',
    ],
    CURLOPT_POSTFIELDS => json_encode([
        'email' => 'tes@example.com',
        'password' => 'password-salah',
    ]),
    CURLOPT_TIMEOUT => 20,
    CURLOPT_VERBOSE => true,
]);

$response = curl_exec($ch);

echo PHP_EOL . "cURL Error: " . curl_error($ch);
echo PHP_EOL . "HTTP Status: " . curl_getinfo($ch, CURLINFO_HTTP_CODE);
echo PHP_EOL . "Response: " . ($response === false ? 'false' : $response);

curl_close($ch);
