<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$response = Illuminate\Support\Facades\Http::baseUrl(
    'https://commodity-bony-common.ngrok-free.dev'
)
->withHeaders([
    'ngrok-skip-browser-warning' => 'true',
])
->acceptJson()
->asJson()
->timeout(15)
->post('/api/auth/login', [
    'email' => 'tes@example.com',
    'password' => 'password-salah',
]);

echo "HTTP Status: " . $response->status() . PHP_EOL;
echo "Response: " . $response->body() . PHP_EOL;
