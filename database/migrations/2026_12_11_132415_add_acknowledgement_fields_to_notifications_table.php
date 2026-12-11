
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('acknowledgement_token_hash')
                ->nullable()
                ->unique();

            $table->string('acknowledgement_response')
                ->nullable();

            $table->timestamp('handed_off_at')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropUnique([
                'acknowledgement_token_hash'
            ]);

            $table->dropColumn([
                'acknowledgement_token_hash',
                'acknowledgement_response',
                'handed_off_at',
            ]);
        });
    }
};
