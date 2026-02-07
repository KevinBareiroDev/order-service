<?php

namespace App\Integrations;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class JsonPlaceholderClient
{
    private const BASE_URL = 'https://jsonplaceholder.typicode.com';

    public function getUserData(int $userId): ?array
    {
        try {
            $response = Http::timeout(10)
                ->get(self::BASE_URL . "/users/{$userId}");

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('JSONPlaceholder API request failed', [
                'user_id' => $userId,
                'status' => $response->status(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('JSONPlaceholder API exception', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function getRandomUserId(): int
    {
        return rand(1, 10);
    }
}
