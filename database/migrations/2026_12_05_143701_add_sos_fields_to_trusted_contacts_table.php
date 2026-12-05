
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trusted_contacts', function (Blueprint $table) {
            $table->string('relationship')->nullable();
            $table->unsignedInteger('priority_order')->default(1);
            $table->boolean('is_selected_for_sos')->default(true);
            $table->timestamp('phone_verified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trusted_contacts', function (Blueprint $table) {
            $table->dropColumn([
                'relationship',
                'priority_order',
                'is_selected_for_sos',
                'phone_verified_at',
            ]);
        });
    }
};
