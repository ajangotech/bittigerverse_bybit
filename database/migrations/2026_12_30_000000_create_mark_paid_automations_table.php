<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mark_paid_automations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('enabled')->default(false);
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamp('last_marked_at')->nullable();
            $table->string('last_status', 20)->default('idle');
            $table->text('last_error')->nullable();
            $table->unsignedInteger('checked_count')->default(0);
            $table->unsignedInteger('marked_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mark_paid_automations');
    }
};
