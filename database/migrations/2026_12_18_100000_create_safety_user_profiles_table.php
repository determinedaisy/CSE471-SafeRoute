<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Report Verification: one row per user holding points, counters and any reporting suspension.
// The users table itself is not changed.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('points')->default(0);
            $table->unsignedInteger('verified_reports')->default(0);
            $table->unsignedInteger('confirmations_given')->default(0);
            $table->unsignedInteger('false_reports')->default(0);
            $table->timestamp('suspended_until')->nullable();
            $table->string('suspension_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safety_user_profiles');
    }
};
