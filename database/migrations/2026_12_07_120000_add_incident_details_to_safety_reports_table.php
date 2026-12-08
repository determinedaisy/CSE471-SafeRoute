<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Additive only: new nullable columns on safety_reports. Existing columns and rows are untouched.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('safety_reports', function (Blueprint $table) {
            $table->date('incident_date')->nullable()->after('description')->index();   // Dhaka local date
            $table->time('incident_time')->nullable()->after('incident_date');          // Dhaka local time
            $table->unsignedTinyInteger('severity')->nullable()->after('incident_time'); // 1 (low) to 5 (high)
            $table->text('original_description')->nullable()->after('severity');        // text before Gemini rewrote it
            $table->boolean('ai_edited')->default(false)->after('original_description');
        });
    }

    public function down(): void
    {
        Schema::table('safety_reports', function (Blueprint $table) {
            $table->dropIndex(['incident_date']);
            $table->dropColumn(['incident_date', 'incident_time', 'severity', 'original_description', 'ai_edited']);
        });
    }
};
