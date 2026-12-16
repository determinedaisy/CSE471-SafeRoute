<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trusted_contacts', function (Blueprint $table) {
            $table->string('telegram_chat_id', 32)->nullable()->after('phone_verified_at');
            $table->timestamp('telegram_linked_at')->nullable()->after('telegram_chat_id');
            $table->string('telegram_link_token_hash', 64)->nullable()->index()->after('telegram_linked_at');
            $table->timestamp('telegram_link_expires_at')->nullable()->after('telegram_link_token_hash');
        });
    }

    public function down(): void
    {
        Schema::table('trusted_contacts', function (Blueprint $table) {
            $table->dropIndex(['telegram_link_token_hash']);
            $table->dropColumn([
                'telegram_chat_id',
                'telegram_linked_at',
                'telegram_link_token_hash',
                'telegram_link_expires_at',
            ]);
        });
    }
};