<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sos_alerts', function (Blueprint $table) {
            $table->unsignedInteger('escalation_count')->default(0)->after('status');
            $table->timestamp('last_escalated_at')->nullable()->after('escalation_count');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedInteger('resend_count')->default(0)->after('status');
            $table->timestamp('last_resent_at')->nullable()->after('resend_count');
        });
    }

    public function down(): void
    {
        Schema::table('sos_alerts', function (Blueprint $table) {
            $table->dropColumn(['escalation_count', 'last_escalated_at']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['resend_count', 'last_resent_at']);
        });
    }
};