<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->string('travel_mode')->nullable();
            $table->decimal('distance_km', 10, 2)->nullable();
            $table->unsignedInteger('estimated_duration_minutes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn([
                'travel_mode',
                'distance_km',
                'estimated_duration_minutes',
            ]);
        });
    }
};