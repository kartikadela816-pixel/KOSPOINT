<?php

$url = 'https://commodity-bony-common.ngrok-free.dev/api/auth/login';

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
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
]);

$response = curl_exec($ch);

echo "Error: " . curl_error($ch) . PHP_EOL;
echo "HTTP: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
echo "Response: " . ($response === false ? 'false' : $response) . PHP_EOL;

curl_close($ch);
