<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// New table only: the text a user types when they pick the "Other" category.
// safety_reports itself is not changed.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_custom_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->unique()->constrained('safety_reports')->cascadeOnDelete();
            $table->string('name', 60);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_custom_categories');
    }
};
