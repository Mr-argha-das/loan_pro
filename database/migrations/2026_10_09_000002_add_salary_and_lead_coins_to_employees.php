<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('employees', 'monthly_salary') || ! Schema::hasColumn('employees', 'coin_per_approved_lead')) {
            Schema::table('employees', function (Blueprint $table) {
                if (! Schema::hasColumn('employees', 'monthly_salary')) {
                    $table->decimal('monthly_salary', 14, 2)->nullable()->after('monthly_target');
                }
                if (! Schema::hasColumn('employees', 'coin_per_approved_lead')) {
                    $table->decimal('coin_per_approved_lead', 10, 2)->default(0)->after('monthly_salary');
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['monthly_salary', 'coin_per_approved_lead'] as $column) {
            if (Schema::hasColumn('employees', $column)) {
                Schema::table('employees', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
