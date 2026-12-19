<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Additive only: new nullable columns on safe_places. Existing rows are untouched.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('safe_places', function (Blueprint $table) {
            if (! Schema::hasColumn('safe_places', 'suggested_by')) {
                // Plain indexed column (no FK) so it also works on SQLite ALTER TABLE.
                $table->unsignedBigInteger('suggested_by')->nullable()->index();
            }
            if (! Schema::hasColumn('safe_places', 'reason')) {
                $table->text('reason')->nullable();            // why the commuter thinks the place is safe
            }
            if (! Schema::hasColumn('safe_places', 'opening_hours')) {
                $table->string('opening_hours')->nullable();   // e.g. "Open 24 hours"
            }
        });
    }

    public function down(): void
    {
        Schema::table('safe_places', function (Blueprint $table) {
            $table->dropIndex(['suggested_by']);
            $table->dropColumn(['suggested_by', 'reason', 'opening_hours']);
        });
    }
};
