<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            if (! Schema::hasColumn('leads', 'renewal_date')) $table->date('renewal_date')->nullable()->index();
            if (! Schema::hasColumn('leads', 'external_application_id')) $table->string('external_application_id', 80)->nullable()->index();
        });
    }
    public function down(): void
    {
        foreach (['renewal_date', 'external_application_id'] as $column) {
            if (Schema::hasColumn('leads', $column)) Schema::table('leads', fn (Blueprint $table) => $table->dropColumn($column));
        }
    }
};
