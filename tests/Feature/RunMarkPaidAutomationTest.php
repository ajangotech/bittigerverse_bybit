<?php

namespace Tests\Feature;

use App\Models\MarkPaidAutomation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RunMarkPaidAutomationTest extends TestCase
{
    use RefreshDatabase;

    public function test_failed_order_marks_are_reported_as_an_error(): void
    {
        $user = $this->createApiUser();
        $automation = MarkPaidAutomation::create([
            'user_id' => $user->id,
            'enabled' => true,
        ]);

        Http::fake([
            'https://api.test/api/pending-orders' => Http::response([
                'result' => [
                    'items' => [[
                        'id' => 'order-1',
                        'status' => '10',
                        'paymentInfo' => [[
                            'paymentType' => 'Bank',
                            'paymentId' => '1',
                        ]],
                    ]],
                ],
            ]),
            'https://api.test/api/mark-as-paid' => Http::response([
                'status' => false,
                'retCode' => 100,
                'ret_msg' => 'Mark as paid rejected',
            ], 400),
        ]);

        Artisan::call('mark-paid:run', ['--user' => $user->id]);

        $automation->refresh();

        $this->assertSame('error', $automation->last_status);
        $this->assertSame(1, $automation->checked_count);
        $this->assertSame(0, $automation->marked_count);
        $this->assertSame(1, $automation->failed_count);
        $this->assertStringContainsString('Mark as paid rejected', $automation->last_error);
    }

    public function test_successful_order_marks_remain_successful(): void
    {
        $user = $this->createApiUser();
        $automation = MarkPaidAutomation::create([
            'user_id' => $user->id,
            'enabled' => true,
        ]);

        Http::fake([
            'https://api.test/api/pending-orders' => Http::response([
                'result' => [
                    'items' => [[
                        'id' => 'order-1',
                        'status' => '10',
                        'paymentInfo' => [[
                            'paymentType' => 'Bank',
                            'paymentId' => '1',
                        ]],
                    ]],
                ],
            ]),
            'https://api.test/api/mark-as-paid' => Http::response([
                'status' => true,
                'retCode' => 0,
                'result' => true,
            ]),
        ]);

        Artisan::call('mark-paid:run', ['--user' => $user->id]);

        $automation->refresh();

        $this->assertSame('success', $automation->last_status);
        $this->assertSame(1, $automation->checked_count);
        $this->assertSame(1, $automation->marked_count);
        $this->assertSame(0, $automation->failed_count);
        $this->assertNull($automation->last_error);
    }

    private function createApiUser(): User
    {
        return User::create([
            'first_name' => 'Automation',
            'last_name' => 'Test',
            'email' => uniqid('automation-', true).'@example.test',
            'password' => 'test-password',
            'api_url' => 'https://api.test/api',
            'bybit_api_key' => 'test-api-key',
            'bybit_api_secret' => 'test-api-secret',
        ]);
    }
}
