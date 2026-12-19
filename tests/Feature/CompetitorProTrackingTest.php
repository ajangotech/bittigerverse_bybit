<?php

namespace Tests\Feature;

use App\Models\CompetitorProTracker;
use App\Models\User;
use App\Services\CompetitorProTrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CompetitorProTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_starting_tracking_persists_the_ad_and_strips_payment_details(): void
    {
        $user = User::create([
            'first_name' => 'Test',
            'last_name' => 'Trader',
            'email' => 'trader@example.test',
            'password' => 'password',
            'api_url' => 'https://api.example.test/api',
            'bybit_api_key' => 'test-key',
            'bybit_api_secret' => 'test-secret',
        ]);

        $response = $this->actingAs($user)->postJson(route('dashboard.competitorpro.tracking.start'), [
            'ad' => [
                'id' => 'ad-123',
                'price' => '100',
                'minAmount' => '10',
                'maxAmount' => '500',
                'paymentTerms' => [
                    ['id' => 'payment-1', 'accountNo' => 'must-not-be-persisted'],
                ],
                'tradingPreferenceSet' => [],
                'tokenId' => 'BTC',
                'currencyId' => 'NGN',
            ],
            'merchant_id' => 'TOPPER-BTC',
            'merchant_name' => 'TOPPER-BTC',
            'plus_mode' => true,
            'timer_ms' => 180000,
            'topper_interval_ms' => 1000,
        ]);

        $response->assertOk()
            ->assertJsonPath('tracker.tracking', true)
            ->assertJsonPath('tracker.ad_payload.paymentTerms.0.id', 'payment-1');

        $this->assertDatabaseHas('competitor_pro_trackers', [
            'user_id' => $user->id,
            'tracking' => true,
            'last_merchant_price' => '100.00000000',
        ]);
        $this->assertSame(
            [['id' => 'payment-1']],
            CompetitorProTracker::firstOrFail()->ad_payload['paymentTerms']
        );
    }

    public function test_expired_plus_timer_reedits_the_saved_ad_in_the_background(): void
    {
        Http::fake([
            '*/ad-price-limit' => Http::response(['price' => '110'], 200),
            '*/update-ad' => Http::response(['retCode' => 0], 200),
        ]);

        $user = User::create([
            'first_name' => 'Test',
            'last_name' => 'Trader',
            'email' => 'background@example.test',
            'password' => 'password',
            'api_url' => 'https://api.example.test/api',
            'bybit_api_key' => 'test-key',
            'bybit_api_secret' => 'test-secret',
        ]);
        $tracker = CompetitorProTracker::create([
            'user_id' => $user->id,
            'ad_payload' => [
                'id' => 'ad-123',
                'price' => '100',
                'priceType' => 0,
                'premium' => 0,
                'minAmount' => '10',
                'maxAmount' => '500',
                'paymentTerms' => [['id' => 'payment-1']],
            ],
            'tracking' => true,
            'plus_mode' => true,
            'timer_ms' => 60000,
            'last_merchant_price' => '100',
            'last_successful_update_at' => now()->subMinutes(2),
        ]);

        app(CompetitorProTrackingService::class)->tick($tracker);

        $tracker->refresh();
        $this->assertSame('110', $tracker->ad_payload['price']);
        $this->assertEquals(110, (float) $tracker->last_merchant_price);
        $this->assertEquals(110, (float) $tracker->latest_topper_price);
        $this->assertSame('Timer resync', $tracker->status);
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/update-ad')
            && $request['id'] === 'ad-123'
            && $request['price'] === '110');
    }

    public function test_background_refresh_stores_latest_topper_quote_without_lowering_the_ad(): void
    {
        Http::fake([
            '*/ad-price-limit' => Http::response(['price' => '95'], 200),
        ]);

        $user = User::create([
            'first_name' => 'Test',
            'last_name' => 'Trader',
            'email' => 'refresh@example.test',
            'password' => 'password',
            'api_url' => 'https://api.example.test/api',
            'bybit_api_key' => 'test-key',
            'bybit_api_secret' => 'test-secret',
        ]);
        $tracker = CompetitorProTracker::create([
            'user_id' => $user->id,
            'ad_payload' => [
                'id' => 'ad-123',
                'price' => '100',
                'minAmount' => '10',
                'maxAmount' => '500',
            ],
            'tracking' => true,
            'plus_mode' => false,
            'timer_ms' => 180000,
            'topper_interval_ms' => 1000,
            'last_merchant_price' => '100',
        ]);

        app(CompetitorProTrackingService::class)->tick($tracker);

        $tracker->refresh();
        $this->assertEquals(95, (float) $tracker->latest_topper_price);
        $this->assertEquals(100, (float) $tracker->last_merchant_price);
        $this->assertSame('100', $tracker->ad_payload['price']);
        Http::assertSentCount(1);
    }

    public function test_active_tracker_can_switch_ads_and_settings_without_stopping(): void
    {
        $user = User::create([
            'first_name' => 'Test',
            'last_name' => 'Trader',
            'email' => 'settings@example.test',
            'password' => 'password',
            'api_url' => 'https://api.example.test/api',
            'bybit_api_key' => 'test-key',
            'bybit_api_secret' => 'test-secret',
        ]);
        CompetitorProTracker::create([
            'user_id' => $user->id,
            'ad_payload' => [
                'id' => 'ad-123',
                'price' => '100',
                'minAmount' => '10',
                'maxAmount' => '500',
            ],
            'tracking' => true,
            'plus_mode' => false,
            'timer_ms' => 180000,
            'topper_interval_ms' => 1000,
            'last_merchant_price' => '100',
        ]);

        $response = $this->actingAs($user)->postJson(route('dashboard.competitorpro.tracking.config'), [
            'ad' => [
                'id' => 'ad-456',
                'price' => '120',
                'minAmount' => '20',
                'maxAmount' => '600',
            ],
            'plus_mode' => true,
            'timer_ms' => 60000,
            'topper_interval_ms' => 2000,
        ]);

        $response->assertOk()
            ->assertJsonPath('tracker.tracking', true)
            ->assertJsonPath('tracker.ad_payload.id', 'ad-456')
            ->assertJsonPath('tracker.plus_mode', true)
            ->assertJsonPath('tracker.timer_ms', 60000)
            ->assertJsonPath('tracker.topper_interval_ms', 2000);
    }
}
