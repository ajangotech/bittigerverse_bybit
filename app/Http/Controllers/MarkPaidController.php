<?php

namespace App\Http\Controllers;

use App\Models\MarkPaidAutomation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MarkPaidController extends Controller
{
    public function page()
    {
        return redirect()->route('dashboard.orders');
    }

    public function status(Request $request): JsonResponse
    {
        $automation = MarkPaidAutomation::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'status' => true,
            'enabled' => $automation->enabled,
            'automation' => $automation,
        ]);
    }

    public function toggle(Request $request): JsonResponse
    {
        $enabled = $request->boolean('enabled');
        $automation = MarkPaidAutomation::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        if ($enabled && (!$request->user()->api_url || !$request->user()->bybit_api_key || !$request->user()->bybit_api_secret)) {
            return response()->json([
                'status' => false,
                'error' => 'Configure the Bybit API URL and credentials before enabling automation.',
                'enabled' => false,
            ], 422);
        }

        $automation->update([
            'enabled' => $enabled,
            'last_status' => $enabled ? 'running' : 'idle',
            'last_error' => null,
        ]);

        if ($enabled) {
            \Illuminate\Support\Facades\Artisan::call('mark-paid:run', [
                '--user' => $request->user()->id,
            ]);
            $automation = $automation->fresh();
        }

        return response()->json([
            'status' => true,
            'enabled' => $automation->enabled,
            'success' => !$enabled || $automation->last_status !== 'error',
            'message' => $enabled
                ? 'Mark as paid automation started.'
                : 'Mark as paid automation stopped.',
            'automation' => $automation,
        ]);
    }

    public function runNow(Request $request): JsonResponse
    {
        \Illuminate\Support\Facades\Artisan::call('mark-paid:run', [
            '--user' => $request->user()->id,
        ]);

        $automation = MarkPaidAutomation::where('user_id', $request->user()->id)->first();

        return response()->json([
            'status' => $automation && $automation->last_status !== 'error',
            'message' => $automation && $automation->last_status === 'error'
                ? $automation->last_error
                : 'Automation check completed.',
            'automation' => $automation,
            'output' => trim(\Illuminate\Support\Facades\Artisan::output()),
        ]);
    }
}
