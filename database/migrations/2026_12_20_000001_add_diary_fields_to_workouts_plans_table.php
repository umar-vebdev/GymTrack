<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workouts_plans', function (Blueprint $table): void {
            $table->json('schedule_days')->nullable()->after('is_active');
            $table->boolean('is_primary')->default(false)->after('schedule_days');
        });
    }

    public function down(): void
    {
        Schema::table('workouts_plans', function (Blueprint $table): void {
            $table->dropColumn(['schedule_days', 'is_primary']);
        });
    }
};

