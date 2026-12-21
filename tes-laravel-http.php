<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $response = Illuminate\Support\Facades\Http::baseUrl(
        'https://commodity-bony-common.ngrok-free.dev'
    )
        ->timeout(15)
        ->acceptJson()
        ->asJson()
        ->post('/api/auth/login', [
            'email' => 'tes@example.com',
            'password' => 'password-salah',
        ]);

    echo "HTTP Status: " . $response->status() . PHP_EOL;
    echo "Response: " . $response->body() . PHP_EOL;

} catch (Throwable $e) {
    echo "Error Class: " . get_class($e) . PHP_EOL;
    echo "Error Message: " . $e->getMessage() . PHP_EOL;
}
