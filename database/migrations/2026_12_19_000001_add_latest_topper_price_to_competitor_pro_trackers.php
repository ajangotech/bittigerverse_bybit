<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competitor_pro_trackers', function (Blueprint $table) {
            $table->decimal('latest_topper_price', 24, 8)->nullable()->after('last_merchant_price');
        });
    }

    public function down(): void
    {
        Schema::table('competitor_pro_trackers', function (Blueprint $table) {
            $table->dropColumn('latest_topper_price');
        });
    }
};
