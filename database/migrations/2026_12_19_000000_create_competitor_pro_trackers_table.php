<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitor_pro_trackers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->json('ad_payload');
            $table->string('merchant_id')->default('TOPPER-BTC');
            $table->string('merchant_name')->default('TOPPER-BTC');
            $table->boolean('tracking')->default(false)->index();
            $table->boolean('plus_mode')->default(false);
            $table->unsignedInteger('timer_ms')->default(180000);
            $table->unsignedInteger('topper_interval_ms')->default(1000);
            $table->timestamp('last_price_check_at')->nullable();
            $table->decimal('last_merchant_price', 24, 8)->nullable();
            $table->timestamp('last_successful_update_at')->nullable();
            $table->string('status')->default('Stopped');
            $table->text('last_error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competitor_pro_trackers');
    }
};
