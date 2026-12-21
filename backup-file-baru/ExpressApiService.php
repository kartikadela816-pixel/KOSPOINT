<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ExpressApiService
{
 
private function client(?string $token = null): PendingRequest
{
    $token ??= session('express_token');

    $request = Http::baseUrl(
        rtrim(config('services.express_api.base_url'), '/')
    )
        ->timeout(config('services.express_api.timeout', 15))
        ->acceptJson()
        ->asJson()
        ->withOptions([
            'curl' => [
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2_0,
            ],
        ])
        ->withHeaders([
            'ngrok-skip-browser-warning' => 'true',
        ]);

    if ($token !== null && $token !== '') {
        $request->withToken($token);
    }

    return $request;
}

    public function get(string $endpoint, ?string $token = null): Response
    {
        return $this->send('GET', $endpoint, [], $token);
    }

    public function post(
        string $endpoint,
        array $data = [],
        ?string $token = null
    ): Response {
        return $this->send('POST', $endpoint, $data, $token);
    }

    public function put(
        string $endpoint,
        array $data = [],
        ?string $token = null
    ): Response {
        return $this->send('PUT', $endpoint, $data, $token);
    }

    public function patch(
        string $endpoint,
        array $data = [],
        ?string $token = null
    ): Response {
        return $this->send('PATCH', $endpoint, $data, $token);
    }

    public function delete(
        string $endpoint,
        ?string $token = null
    ): Response {
        return $this->send('DELETE', $endpoint, [], $token);
    }

public function upload(
    string $endpoint,
    \Illuminate\Http\UploadedFile $file,
    string $fieldName,
    ?string $token = null
): Response {
    try {
        $request = Http::baseUrl(
            rtrim(config('services.express_api.base_url'), '/')
        )
            ->timeout(config('services.express_api.timeout', 15))
            ->acceptJson();

        if ($token !== null && $token !== '') {
            $request->withToken($token);
        }

        return $request
            ->attach(
                $fieldName,
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )
            ->post('/' . ltrim($endpoint, '/'));
    } catch (ConnectionException $e) {
        Log::error('Upload ke Express API gagal.', [
            'endpoint' => $endpoint,
            'message' => $e->getMessage(),
        ]);

        throw new RuntimeException(
            'Tidak dapat terhubung ke server Express API.',
            0,
            $e
        );
    }
}

    private function send(
        string $method,
        string $endpoint,
        array $data = [],
        ?string $token = null
    ): Response {
        try {
            return $this->client($token)->send(
                $method,
                '/' . ltrim($endpoint, '/'),
                ['json' => $data]
            );
        } catch (ConnectionException $e) {
            Log::error('Koneksi ke Express API gagal.', [
                'method' => $method,
                'endpoint' => $endpoint,
                'message' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Tidak dapat terhubung ke server Express API.',
                0,
                $e
            );
        }
    }
}
