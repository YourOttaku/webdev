<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExternalTaskService
{
    private const BASE_URL = 'https://jsonplaceholder.typicode.com';

    # отримати список
    public function getExternalTasks(?int $limit = null): array
    {
        $query = $limit !== null ? ['_limit' => $limit] : [];

        return $this->send('GET', '/todos', $query);
    }

    # отримати задачу по id
    public function getExternalTaskById(int $id): array
    {
        return $this->send('GET', "/todos/{$id}");
    }

    # відправити дані задачі
    public function sendTaskData(array $data): array
    {
        return $this->send('POST', '/todos', $data);
    }

    # виконання та обробка запитів json
    private function send(string $method, string $path, array $payload = []): array
    {
        $url = self::BASE_URL . $path;

        try {
            $request = Http::timeout(5)->acceptJson();

            $response = $method === 'GET'
                ? $request->get($url, $payload)
                : $request->post($url, $payload);
        } catch (ConnectionException $e) {
            # збій підключення або перевищено таймаут
            Log::error("ExternalTaskService: збій підключення {$method} {$url}", [
                'message' => $e->getMessage(),
            ]);
            # повернути масив або помилку
            return [
                'success' => false,
                'status' => null,
                'data' => null,
                'error' => 'зовнішній сервіс недоступний :(',
            ];
        }

        return $this->handle($method, $url, $response);
    }

    # перевірка та логування 
    private function handle(string $method, string $url, Response $response): array
    {
        if ($response->successful()) {
            Log::info("ExternalTaskService: {$method} {$url}", [
                'status' => $response->status(),
            ]);

            return [
                'success' => true,
                'status' => $response->status(),
                'data' => $response->json(),
                'error' => null,
            ];
        }

        # логи помилок
        Log::error("ExternalTaskService: помилка {$method} {$url}", [
            'status' => $response->status(),
        ]);

        return [
            'success' => false,
            'status' => $response->status(),
            'data' => null,
            'error' => "зовнішній сервіс повернув статус {$response->status()}",
        ];
    }
}