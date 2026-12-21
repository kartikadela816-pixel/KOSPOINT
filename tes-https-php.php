<?php

$urls = [
    'https://example.com',
    'https://www.google.com',
    'https://commodity-bony-common.ngrok-free.dev/api/kos',
];

foreach ($urls as $url) {
    echo PHP_EOL . "Menguji: $url" . PHP_EOL;

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => [
            'ngrok-skip-browser-warning: true',
        ],
    ]);

    $response = curl_exec($ch);

    echo "Error: " . curl_error($ch) . PHP_EOL;
    echo "HTTP: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;

    curl_close($ch);
}
