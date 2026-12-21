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
    ],
    CURLOPT_POSTFIELDS => json_encode([
        'email' => 'tes@example.com',
        'password' => 'password-salah',
    ]),
    CURLOPT_TIMEOUT => 15,
]);

$response = curl_exec($ch);

echo "cURL Error: " . curl_error($ch) . PHP_EOL;
echo "HTTP Status: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
echo "Response: " . ($response === false ? 'false' : $response) . PHP_EOL;

curl_close($ch);
