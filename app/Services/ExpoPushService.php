<?php

namespace App\Services;

use App\Models\DeviceToken;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExpoPushService
{
    private const string EXPO_PUSH_URL = 'https://exp.host/--/api/v2/push/send';

    /**
     * @param  iterable<int, string>  $tokens
     * @param  array<string, mixed>  $data
     */
    public function sendToTokens(iterable $tokens, string $title, string $body, array $data = []): int
    {
        $validTokens = Collection::make($tokens)
            ->map(static fn (string $token): string => trim($token))
            ->filter(static fn (string $token): bool => str_starts_with($token, 'ExponentPushToken[') || str_starts_with($token, 'ExpoPushToken['))
            ->unique()
            ->values();

        if ($validTokens->isEmpty()) {
            return 0;
        }

        $sent = 0;

        foreach ($validTokens->chunk(100) as $chunk) {
            $payload = $chunk->map(static fn (string $token): array => [
                'to' => $token,
                'sound' => 'default',
                'title' => $title,
                'body' => $body,
                'data' => $data,
            ])->values()->all();

            try {
                $response = Http::acceptJson()
                    ->asJson()
                    ->timeout(10)
                    ->post(self::EXPO_PUSH_URL, $payload);

                if ($response->successful()) {
                    $sent += $chunk->count();
                    $this->cleanupInvalidTokens($chunk->values()->all(), $response->json('data', []));
                } else {
                    Log::warning('Expo push request failed', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('Expo push exception', ['error' => $e->getMessage()]);
            }
        }

        return $sent;
    }

    /**
     * @param  array<int, string>  $tokens
     * @param  array<int, array<string, mixed>>  $tickets
     */
    private function cleanupInvalidTokens(array $tokens, array $tickets): void
    {
        $invalidTokens = [];

        foreach ($tickets as $index => $ticket) {
            if (($ticket['status'] ?? null) === 'error' && ($ticket['details']['error'] ?? null) === 'DeviceNotRegistered') {
                if (isset($tokens[$index])) {
                    $invalidTokens[] = $tokens[$index];
                }
            }
        }

        if ($invalidTokens !== []) {
            DeviceToken::query()->whereIn('token', $invalidTokens)->delete();
        }
    }
}
