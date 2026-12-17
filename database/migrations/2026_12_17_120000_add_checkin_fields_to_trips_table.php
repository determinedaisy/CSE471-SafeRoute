<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->json('checkin_contact_ids')->nullable();
            $table->unsignedSmallInteger('checkin_grace_seconds')->nullable();
            $table->timestamp('checkin_reminded_at')->nullable();
            $table->timestamp('checkin_alerted_at')->nullable();
            $table->json('checkin_delivery')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn([
                'checkin_contact_ids',
                'checkin_grace_seconds',
                'checkin_reminded_at',
                'checkin_alerted_at',
                'checkin_delivery',
            ]);
        });
    }
};
