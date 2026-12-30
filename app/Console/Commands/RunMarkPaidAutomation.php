<?php

namespace App\Console\Commands;

use App\Models\MarkPaidAutomation;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RunMarkPaidAutomation extends Command
{
    protected $signature = 'mark-paid:run {--user= : Run automation for only this user ID}';
    protected $description = 'Check pending Bybit orders and mark them as paid';

    public function handle(): int
    {
        $query = MarkPaidAutomation::query()->with('user');

        if ($this->option('user')) {
            $query->where('user_id', (int) $this->option('user'));
        } else {
            $query->where('enabled', true);
        }

        $automations = $query->get();

        foreach ($automations as $automation) {
            $this->runForAutomation($automation);
        }

        $this->info("Processed {$automations->count()} enabled automation(s).");
        return self::SUCCESS;
    }

    private function runForAutomation(MarkPaidAutomation $automation): void
    {
        /** @var User $user */
        $user = $automation->user;

        if (!$user || !$user->api_url || !$user->bybit_api_key || !$user->bybit_api_secret) {
            $automation->update([
                'last_status' => 'error',
                'last_error' => 'Bybit API credentials or API URL are missing.',
                'last_checked_at' => now(),
            ]);
            return;
        }

        $automation->update([
            'last_status' => 'running',
            'last_error' => null,
            'last_checked_at' => now(),
        ]);

        try {
            $baseUrl = rtrim($user->api_url, '/');
            $credentials = [
                'api_key' => $user->bybit_api_key,
                'api_secret' => $user->bybit_api_secret,
                'page' => 1,
                'size' => 100,
            ];

            $pendingResponse = Http::timeout(30)
                ->acceptJson()
                ->post($baseUrl.'/pending-orders', $credentials);

            if (!$pendingResponse->ok()) {
                throw new \RuntimeException('Pending order check failed: HTTP '.$pendingResponse->status());
            }

            $pendingData = $pendingResponse->json();
            $orders = $pendingData['result']['items']
                ?? $pendingData['items']
                ?? [];

            $marked = 0;
            $failed = 0;

            foreach ($orders as $order) {
                if ((string) ($order['status'] ?? '') !== '10') {
                    continue;
                }

                $paymentInfo = $order['paymentInfo'][0] ?? [];
                $paymentType = $paymentInfo['paymentType']
                    ?? $order['paymentType']
                    ?? '';
                $paymentId = $paymentInfo['paymentId']
                    ?? $order['paymentId']
                    ?? '';

                if ((string) $order['id'] === '' || (string) $paymentType === '' || (string) $paymentId === '') {
                    $failed++;
                    continue;
                }

                $markResponse = Http::timeout(30)
                    ->acceptJson()
                    ->post($baseUrl.'/mark-as-paid', [
                        'api_key' => $user->bybit_api_key,
                        'api_secret' => $user->bybit_api_secret,
                        'orderId' => (string) $order['id'],
                        'paymentType' => (string) $paymentType,
                        'paymentId' => (string) $paymentId,
                    ]);

                $markData = $markResponse->json() ?? [];
                $successful = $markResponse->ok()
                    && (
                        !empty($markData['result'])
                        || (int) ($markData['ret_code'] ?? -1) === 0
                        || (int) ($markData['retCode'] ?? -1) === 0
                        || ($markData['status'] ?? null) === true
                    );

                if ($successful) {
                    $marked++;
                } else {
                    $failed++;
                }
            }

            $automation->update([
                'last_status' => 'success',
                'last_error' => $failed > 0 ? "{$failed} order(s) could not be marked as paid." : null,
                'last_checked_at' => now(),
                'last_marked_at' => $marked > 0 ? now() : $automation->last_marked_at,
                'checked_count' => $automation->checked_count + count($orders),
                'marked_count' => $automation->marked_count + $marked,
                'failed_count' => $automation->failed_count + $failed,
            ]);
        } catch (\Throwable $exception) {
            Log::error('Mark paid automation failed', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);

            $automation->update([
                'last_status' => 'error',
                'last_error' => $exception->getMessage(),
                'last_checked_at' => now(),
            ]);
        }
    }
}
