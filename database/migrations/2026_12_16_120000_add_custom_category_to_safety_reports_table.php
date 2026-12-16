<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Additive only: stores the text a user types when they pick the "Other" category.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('safety_reports', function (Blueprint $table) {
            $table->string('custom_category', 60)->nullable()->after('category_id');
        });
    }

    public function down(): void
    {
        Schema::table('safety_reports', function (Blueprint $table) {
            $table->dropColumn('custom_category');
        });
    }
};
