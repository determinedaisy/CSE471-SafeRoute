<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trusted_contact_devices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('trusted_contact_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('fcm_token', 500)->unique();

            $table->string('device_name')->nullable();

            $table->timestamp('last_used_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trusted_contact_devices');
    }
};