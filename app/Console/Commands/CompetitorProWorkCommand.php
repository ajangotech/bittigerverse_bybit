<?php

namespace App\Console\Commands;

use App\Models\CompetitorProTracker;
use App\Services\CompetitorProTrackingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class CompetitorProWorkCommand extends Command
{
    protected $signature = 'competitor-pro:work {--once : Process active trackers once and exit}';

    protected $description = 'Run persisted Competitor Pro tracking sessions';

    public function handle(CompetitorProTrackingService $service): int
    {
        do {
            $trackers = CompetitorProTracker::query()->where('tracking', true)->get();

            foreach ($trackers as $tracker) {
                try {
                    $service->tick($tracker);
                } catch (Throwable $exception) {
                    $error = $exception->getMessage();
                    $hasNewError = $tracker->last_error !== $error;
                    $tracker->forceFill([
                        'status' => 'Connection/API error; retrying',
                        'last_error' => $error,
                    ])->save();

                    if ($hasNewError) {
                        Log::warning('Competitor Pro tracking tick failed.', [
                            'tracker_id' => $tracker->id,
                            'error' => $error,
                        ]);
                    }
                }
            }

            if (!$this->option('once')) {
                usleep(200000);
            }
        } while (!$this->option('once'));

        return self::SUCCESS;
    }
}
