<?php

namespace App\Http\Controllers;

use App\Models\Competitor;
use App\Models\User;
use App\Models\CompetitorProTracker;
use Illuminate\Http\Request;

class CompetitorController extends Controller
{
    public function competitor()
    {
        $competitors = Competitor::first();
        return view('payments.competitor', compact('competitors'));
    }

    public function competitorpro()
    {
        $competitors = Competitor::first();
        $users = User::all();
        return view('payments.competitorpro', compact('competitors', 'users'));
    }

    public function switchmerchant()
    {
        return view('payments.switchmerchant');
    }    

    public function store(Request $request)
    {
        $competitor = Competitor::updateOrCreate(
            [
                'merchant_id' => $request->merchant_id
            ],
            [
                'username' => $request->username,
                'price' => $request->price
            ]
        );

        return response()->json([
            'status' => true,
            'data' => $competitor
        ]);
    }

    public function toppercopier()
    {
        $users = User::get();
        return view('payments.toppercopier', compact('users'));
    }

    public function toppercopier2()
    {
        $users = User::get();
        return view('payments.toppercopier2', compact('users'));
    }

    public function competitorProStatus(Request $request)
    {
        $tracker = CompetitorProTracker::firstOrCreate(
            ['user_id' => $request->user()->id],
            [
                'ad_payload' => [],
                'merchant_id' => 'TOPPER-BTC',
                'merchant_name' => 'TOPPER-BTC',
                'tracking' => false,
                'plus_mode' => false,
                'timer_ms' => 180000,
                'topper_interval_ms' => 1000,
                'status' => 'Stopped',
            ]
        );

        return response()->json([
            'status' => true,
            'tracker' => $tracker,
        ]);
    }

    public function saveCompetitorPro(Request $request)
    {
        $validated = $request->validate([
            'ad_payload' => 'nullable|array',
            'merchant_id' => 'nullable|string|max:100',
            'merchant_name' => 'nullable|string|max:255',
            'plus_mode' => 'boolean',
            'timer_ms' => 'integer|min:60000|max:420000',
            'topper_interval_ms' => 'integer|min:200|max:10000',
            'latest_topper_price' => 'nullable|numeric',
            'last_merchant_price' => 'nullable|numeric',
            'last_successful_update_at' => 'nullable|date',
        ]);

        $tracker = CompetitorProTracker::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                ...$validated,
                'ad_payload' => $validated['ad_payload'] ?? [],
            ]
        );

        return response()->json([
            'status' => true,
            'tracker' => $tracker,
        ]);
    }

    public function toggleCompetitorPro(Request $request)
    {
        $validated = $request->validate([
            'tracking' => 'required|boolean',
            'ad_payload' => 'nullable|array',
            'merchant_id' => 'nullable|string|max:100',
            'merchant_name' => 'nullable|string|max:255',
            'plus_mode' => 'boolean',
            'timer_ms' => 'integer|min:60000|max:420000',
            'topper_interval_ms' => 'integer|min:200|max:10000',
            'latest_topper_price' => 'nullable|numeric',
            'last_merchant_price' => 'nullable|numeric',
            'last_successful_update_at' => 'nullable|date',
        ]);

        $tracking = (bool) $validated['tracking'];
        $tracker = CompetitorProTracker::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                ...$validated,
                'ad_payload' => $validated['ad_payload'] ?? [],
                'status' => $tracking ? 'Tracking Active' : 'Stopped',
                'last_error' => null,
                'last_successful_update_at' => $validated['last_successful_update_at'] ?? ($tracking ? now() : null),
            ]
        );

        return response()->json([
            'status' => true,
            'tracking' => $tracker->tracking,
            'message' => $tracking
                ? 'Competitor Pro tracking started.'
                : 'Competitor Pro tracking stopped.',
            'tracker' => $tracker,
        ]);
    }

    public function updatePrice(Request $request)
    {
        Competitor::where(
            'merchant_id',
            $request->merchant_id
        )->update([
            'price' => $request->price
        ]);

        return response()->json([
            'status' => true
        ]);
    }
}
