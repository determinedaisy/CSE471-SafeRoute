<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
    $table->foreignId('trip_id')->nullable()->constrained()->onDelete('set null');
    $table->foreignId('sos_alert_id')->nullable()->constrained()->onDelete('set null');
    $table->foreignId('trusted_contact_id')->nullable()->constrained()->onDelete('set null');
    $table->string('type');
    $table->string('recipient');
    $table->text('message');
    $table->string('status')->default('pending');
    $table->timestamp('sent_at')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
