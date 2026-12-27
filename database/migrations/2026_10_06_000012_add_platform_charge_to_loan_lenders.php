<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('loan_lenders', 'platform_charge')) {
            Schema::table('loan_lenders', fn (Blueprint $table) => $table->decimal('platform_charge', 14, 2)->nullable()->after('processing_fee'));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('loan_lenders', 'platform_charge')) Schema::table('loan_lenders', fn (Blueprint $table) => $table->dropColumn('platform_charge'));
    }
};
