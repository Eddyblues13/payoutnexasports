<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('vat_code', 100)->nullable()->after('suspended_at');
            $table->string('bvt_code', 100)->nullable()->after('vat_code');
            $table->string('bot_code', 100)->nullable()->after('bvt_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['vat_code', 'bvt_code', 'bot_code']);
        });
    }
};
