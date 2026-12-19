<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Report Verification, part 2: consent, short-lived location pings, confirmations and in-app notifications.
// New tables only. (The existing "notifications" table belongs to SOS and is left alone.)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->boolean('share_location')->default(false);
            $table->boolean('email_requests')->default(false);
            $table->timestamps();
        });

        Schema::create('safety_location_pings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamp('recorded_at');

            $table->index('recorded_at');
            $table->index(['user_id', 'recorded_at']);
        });

        Schema::create('safety_report_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('safety_reports')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('decision', 10);   // confirmed | declined (declining is never a false report)
            $table->timestamps();

            $table->unique(['report_id', 'user_id']);
        });

        Schema::create('safety_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('report_id')->nullable()->constrained('safety_reports')->nullOnDelete();
            $table->string('type', 30);       // confirm_request | report_verified
            $table->string('title');
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamp('emailed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'report_id', 'type']);
            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safety_notifications');
        Schema::dropIfExists('safety_report_confirmations');
        Schema::dropIfExists('safety_location_pings');
        Schema::dropIfExists('safety_consents');
    }
};
