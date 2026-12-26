<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('insurance_applications', function (Blueprint $table) {
            $table->date('renewal_date')->nullable()->index()->after('policy_end_date');
        });

        $settings = [
            ['company', 'login_description', 'LoanPro helps you manage leads, lending, insurance and collections from one secure workspace.', 'textarea', 'Login page description', 'Shown below the company logo on the login page.'],
            ['notifications', 'insurance_renewal_notifications_enabled', '1', 'boolean', 'Insurance renewal notifications', 'Master switch for renewal reminder emails.'],
            ['notifications', 'insurance_renewal_notify_admin', '1', 'boolean', 'Send renewal alerts to Admin', null],
            ['notifications', 'insurance_renewal_notify_office_leads', '0', 'boolean', 'Send renewal alerts to Office Leads', null],
            ['notifications', 'insurance_renewal_office_leads', '', 'text', 'Office Lead email addresses', 'Comma-separated email addresses.'],
        ];
        foreach ($settings as $i => [$group, $key, $value, $type, $label, $description]) {
            Setting::query()->updateOrCreate(['key' => $key], compact('group', 'key', 'value', 'type', 'label', 'description') + ['sort_order' => 80 + $i]);
        }
    }

    public function down(): void
    {
        Schema::table('insurance_applications', fn (Blueprint $table) => $table->dropColumn('renewal_date'));
        Setting::query()->whereIn('key', ['login_description', 'insurance_renewal_notifications_enabled', 'insurance_renewal_notify_admin', 'insurance_renewal_notify_office_leads', 'insurance_renewal_office_leads'])->delete();
    }
};
