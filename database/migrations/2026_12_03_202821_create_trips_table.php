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
        Schema::create('trips', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('start_location');
    $table->string('destination');
    $table->decimal('start_latitude', 10, 7)->nullable();
    $table->decimal('start_longitude', 10, 7)->nullable();
    $table->decimal('destination_latitude', 10, 7)->nullable();
    $table->decimal('destination_longitude', 10, 7)->nullable();
    $table->timestamp('started_at')->nullable();
    $table->timestamp('expected_arrival')->nullable();
    $table->timestamp('ended_at')->nullable();
    $table->string('status')->default('planned');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
