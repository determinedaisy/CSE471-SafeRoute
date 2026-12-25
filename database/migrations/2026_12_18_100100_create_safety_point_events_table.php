<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Every point a user earns, one row each, so points can be explained and never awarded twice.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_point_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('report_id')->nullable()->constrained('safety_reports')->nullOnDelete();
            $table->string('type', 30);
            $table->integer('points');
            $table->timestamps();

            $table->unique(['user_id', 'report_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safety_point_events');
    }
};
