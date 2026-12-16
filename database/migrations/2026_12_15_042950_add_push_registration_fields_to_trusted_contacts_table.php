
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trusted_contacts', function (Blueprint $table) {
            $table->string('push_registration_token_hash', 64)
                ->nullable()
                ->unique();

            $table->timestamp('push_registration_expires_at')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trusted_contacts', function (Blueprint $table) {
            $table->dropUnique([
                'push_registration_token_hash'
            ]);

            $table->dropColumn([
                'push_registration_token_hash',
                'push_registration_expires_at'
            ]);
        });
    }
};
