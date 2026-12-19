<?php

namespace App\Services;

use App\Models\CompetitorProTracker;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class CompetitorProTrackingService
{
    public function tick(CompetitorProTracker $tracker): void
    {
        $tracker->refresh();
        if (!$tracker->tracking) {
            return;
        }

        if ($tracker->last_price_check_at
            && $tracker->last_price_check_at->copy()->addMilliseconds($tracker->topper_interval_ms)->isFuture()) {
            return;
        }

        $user = $tracker->user;
        if (!$user || !$user->api_url || !$user->bybit_api_key || !$user->bybit_api_secret) {
            throw new RuntimeException('API URL or Bybit credentials are missing.');
        }

        $baseUrl = rtrim($user->api_url, '/');
        $ad = $tracker->ad_payload;
        $tracker->forceFill(['last_price_check_at' => now()])->save();
        $credentials = [
            'api_key' => $user->bybit_api_key,
            'api_secret' => $user->bybit_api_secret,
        ];

        $response = Http::acceptJson()
            ->timeout(10)
            ->post($baseUrl . '/ad-price-limit', array_merge($ad, $credentials, [
                'price' => '999999999',
            ]));

        if (!$response->successful() || $response->json('error')) {
            throw new RuntimeException($response->json('error') ?: "Price-limit request failed (HTTP {$response->status()}).");
        }

        $price = $response->json('price');
        if (!is_numeric($price)) {
            throw new RuntimeException('Price-limit response did not contain a numeric price.');
        }

        $price = (float) $price;
        $lastPrice = $tracker->last_merchant_price === null
            ? (float) ($ad['price'] ?? 0)
            : (float) $tracker->last_merchant_price;
        $timerExpired = $tracker->plus_mode
            && $tracker->last_successful_update_at
            && $tracker->last_successful_update_at->copy()->addMilliseconds($tracker->timer_ms)->isPast();

        $tracker->forceFill([
            'last_error' => null,
            'status' => $timerExpired ? 'Timer expired; syncing price' : "At limit ({$lastPrice})",
        ])->save();

        if ($price > $lastPrice || $timerExpired) {
            $this->updateAdUntilSuccessful(
                $tracker,
                $credentials,
                $baseUrl,
                $price,
                $timerExpired ? 100 : 200,
                $timerExpired ? 'Timer resync' : 'Tracking price increase'
            );
        }
    }

    private function updateAdUntilSuccessful(
        CompetitorProTracker $tracker,
        array $credentials,
        string $baseUrl,
        float $price,
        int $retryDelayMs,
        string $status
    ): void {
        while (true) {
            $tracker->refresh();
            if (!$tracker->tracking) {
                return;
            }

            try {
                $response = Http::acceptJson()
                    ->timeout(10)
                    ->post($baseUrl . '/update-ad', array_merge(
                        $tracker->ad_payload,
                        $credentials,
                        ['price' => (string) $price]
                    ));

                $data = $response->json() ?? [];
                $apiCode = $data['retCode'] ?? $data['ret_code'] ?? 0;
                if ($response->successful() && empty($data['error']) && (int) $apiCode === 0) {
                    $adPayload = $tracker->ad_payload;
                    $adPayload['price'] = (string) $price;
                    $tracker->forceFill([
                        'ad_payload' => $adPayload,
                        'last_merchant_price' => $price,
                        'last_successful_update_at' => now(),
                        'status' => $status,
                        'last_error' => null,
                    ])->save();

                    return;
                }

                $error = $data['error']
                    ?? ($apiCode ? ($data['retMsg'] ?? $data['ret_msg'] ?? "Bybit rejected the ad update ({$apiCode}).") : null)
                    ?? "Ad update failed (HTTP {$response->status()}).";
            } catch (Throwable $exception) {
                $error = $exception->getMessage();
            }

            $tracker->forceFill([
                'status' => 'Update failed; retrying',
                'last_error' => $error,
            ])->save();

            usleep($retryDelayMs * 1000);
        }
    }
}
