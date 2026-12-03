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
        Schema::create('safe_places', function (Blueprint $table) {
    $table->id();
    $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
    $table->string('name');
    $table->string('category');
    $table->text('description')->nullable();
    $table->string('address')->nullable();
    $table->decimal('latitude', 10, 7);
    $table->decimal('longitude', 10, 7);
    $table->string('phone')->nullable();
    $table->string('status')->default('pending');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('safe_places');
    }
};
