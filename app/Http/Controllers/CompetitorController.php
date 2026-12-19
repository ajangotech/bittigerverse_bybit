<?php

namespace App\Http\Controllers;

use App\Models\Competitor;
use App\Models\CompetitorProTracker;
use App\Models\User;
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

    public function startCompetitorProTracking(Request $request)
    {
        $validated = $request->validate([
            'ad' => 'required|array',
            'ad.id' => 'required',
            'ad.price' => 'nullable|numeric',
            'ad.priceType' => 'nullable|integer',
            'ad.premium' => 'nullable|numeric',
            'ad.minAmount' => 'required|numeric',
            'ad.maxAmount' => 'required|numeric',
            'ad.paymentTerms' => 'nullable|array',
            'ad.tradingPreferenceSet' => 'nullable|array',
            'ad.tokenId' => 'nullable',
            'ad.currencyId' => 'nullable',
            'ad.remark' => 'nullable|string',
            'ad.quantity' => 'nullable',
            'ad.lastQuantity' => 'nullable',
            'ad.paymentPeriod' => 'nullable|integer|min:1',
            'merchant_id' => 'required|in:TOPPER-BTC',
            'merchant_name' => 'required|string|max:100',
            'plus_mode' => 'required|boolean',
            'timer_ms' => 'required|integer|between:60000,420000',
            'topper_interval_ms' => 'required|integer|between:200,10000',
        ]);

        $ad = $validated['ad'];
        $payload = $this->buildCompetitorProAdPayload($ad);

        $tracker = CompetitorProTracker::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'ad_payload' => $payload,
                'merchant_id' => $validated['merchant_id'],
                'merchant_name' => $validated['merchant_name'],
                'tracking' => true,
                'plus_mode' => $validated['plus_mode'],
                'timer_ms' => $validated['timer_ms'],
                'topper_interval_ms' => $validated['topper_interval_ms'],
                'last_merchant_price' => $ad['price'] ?? null,
                'latest_topper_price' => null,
                'last_successful_update_at' => now(),
                'status' => 'Tracking active',
                'last_error' => null,
            ]
        );

        return response()->json(['tracker' => $tracker]);
    }

    public function updateCompetitorProTracking(Request $request)
    {
        $validated = $request->validate([
            'ad' => 'sometimes|required|array',
            'ad.id' => 'required_with:ad',
            'ad.price' => 'nullable|numeric',
            'ad.priceType' => 'nullable|integer',
            'ad.premium' => 'nullable|numeric',
            'ad.minAmount' => 'required_with:ad|numeric',
            'ad.maxAmount' => 'required_with:ad|numeric',
            'ad.paymentTerms' => 'nullable|array',
            'ad.tradingPreferenceSet' => 'nullable|array',
            'ad.tokenId' => 'nullable',
            'ad.currencyId' => 'nullable',
            'ad.remark' => 'nullable|string',
            'ad.quantity' => 'nullable',
            'ad.lastQuantity' => 'nullable',
            'ad.paymentPeriod' => 'nullable|integer|min:1',
            'merchant_id' => 'sometimes|required|in:TOPPER-BTC',
            'merchant_name' => 'sometimes|required|string|max:100',
            'plus_mode' => 'sometimes|required|boolean',
            'timer_ms' => 'sometimes|required|integer|between:60000,420000',
            'topper_interval_ms' => 'sometimes|required|integer|between:200,10000',
        ]);

        $tracker = CompetitorProTracker::where('user_id', $request->user()->id)->first();
        if (!$tracker) {
            return response()->json(['message' => 'No Competitor Pro tracker is configured.'], 404);
        }

        $updates = [];
        if (array_key_exists('ad', $validated)) {
            $ad = $validated['ad'];
            $updates += [
                'ad_payload' => $this->buildCompetitorProAdPayload($ad),
                'last_merchant_price' => $ad['price'] ?? null,
                'latest_topper_price' => null,
                'last_successful_update_at' => now(),
                'last_price_check_at' => null,
                'status' => 'Ad changed; tracking active',
            ];
        }

        if (array_key_exists('merchant_id', $validated)) {
            $updates['merchant_id'] = $validated['merchant_id'];
        }
        if (array_key_exists('merchant_name', $validated)) {
            $updates['merchant_name'] = $validated['merchant_name'];
        }
        if (array_key_exists('plus_mode', $validated)) {
            if ($tracker->plus_mode !== $validated['plus_mode']) {
                $updates['last_successful_update_at'] = now();
            }
            $updates['plus_mode'] = $validated['plus_mode'];
        }
        if (array_key_exists('timer_ms', $validated)) {
            $updates['timer_ms'] = $validated['timer_ms'];
        }
        if (array_key_exists('topper_interval_ms', $validated)) {
            $updates['topper_interval_ms'] = $validated['topper_interval_ms'];
            $updates['last_price_check_at'] = null;
        }

        $tracker->fill($updates)->save();

        return response()->json(['tracker' => $tracker->fresh()]);
    }

    private function buildCompetitorProAdPayload(array $ad): array
    {
        $paymentTerms = collect($ad['paymentTerms'] ?? [])
            ->filter(fn ($term) => is_array($term) && !empty($term['id']))
            ->map(fn ($term) => ['id' => (string) $term['id']])
            ->values()
            ->all();

        return [
            'id' => $ad['id'],
            'price' => $ad['price'] ?? null,
            'priceType' => $ad['priceType'] ?? 0,
            'premium' => $ad['premium'] ?? 0,
            'minAmount' => $ad['minAmount'],
            'maxAmount' => $ad['maxAmount'],
            'paymentTerms' => $paymentTerms,
            'tradingPreferenceSet' => $ad['tradingPreferenceSet'] ?? [],
            'paymentPeriod' => $ad['paymentPeriod'] ?? 15,
            'quantity' => $ad['quantity'] ?? null,
            'lastQuantity' => $ad['lastQuantity'] ?? null,
            'remark' => $ad['remark'] ?? '',
            'tokenId' => $ad['tokenId'] ?? null,
            'currencyId' => $ad['currencyId'] ?? null,
        ];
    }

    public function stopCompetitorProTracking(Request $request)
    {
        $tracker = CompetitorProTracker::where('user_id', $request->user()->id)->first();
        if ($tracker) {
            $tracker->update([
                'tracking' => false,
                'status' => 'Stopped',
            ]);
        }

        return response()->json(['status' => 'stopped']);
    }

    public function competitorProTrackingStatus(Request $request)
    {
        $tracker = CompetitorProTracker::where('user_id', $request->user()->id)->first();

        return response()->json(['tracker' => $tracker]);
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
