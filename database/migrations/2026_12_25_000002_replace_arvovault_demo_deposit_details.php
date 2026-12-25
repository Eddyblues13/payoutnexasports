<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('deposit_accounts')) {
            DB::table('deposit_accounts')
                ->whereIn('account_details', ['$arvovault', '$arvovault-demo'])
                ->update(['account_details' => '$payoutnexasports']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
