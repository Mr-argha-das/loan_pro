<?php

namespace App\Console\Commands;

use App\Models\InsuranceApplication;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendInsuranceRenewalReminders extends Command
{
    protected $signature = 'insurance:send-renewal-reminders {--days=10}';
    protected $description = 'Send email reminders for insurance policies due for renewal';

    public function handle(): int
    {
        if (! Setting::get('insurance_renewal_notifications_enabled', true)) {
            $this->info('Insurance renewal notifications are disabled.'); return self::SUCCESS;
        }
        $days = max(1, (int) $this->option('days'));
        $policies = InsuranceApplication::query()->with(['customer', 'insurer', 'plan'])
            ->whereNotNull('renewal_date')->whereBetween('renewal_date', [today(), today()->addDays($days)])->get();
        $recipients = [];
        if (Setting::get('insurance_renewal_notify_admin', true)) {
            $recipients = array_merge($recipients, User::query()->whereHas('role', fn ($q) => $q->where('slug', 'admin'))->pluck('email')->all());
        }
        if (Setting::get('insurance_renewal_notify_office_leads', false)) {
            $recipients = array_merge($recipients, array_filter(array_map('trim', explode(',', (string) Setting::get('insurance_renewal_office_leads', '')))));
        }
        foreach ($policies as $policy) {
            $subject = 'Insurance renewal due: '.($policy->customer?->name ?? $policy->application_code);
            $body = "Insurance renewal reminder\n\nCustomer: {$policy->customer?->name}\nPolicy: ".($policy->policy_number ?? $policy->application_code)."\nPlan: ".($policy->plan?->name ?? 'Insurance policy')."\nInsurer: ".($policy->insurer?->name ?? '—')."\nRenewal date: ".$policy->renewal_date?->format('d M Y')."\nContact: ".($policy->customer?->mobile ?? '—');
            $customerEmail = $policy->customer?->email;
            $to = array_values(array_unique(array_filter(array_merge($customerEmail ? [$customerEmail] : [], $recipients))));
            if ($to) Mail::raw($body, function ($mail) use ($to, $subject) { $mail->to($to)->subject($subject); });
        }
        $this->info("Processed {$policies->count()} renewal(s).");
        return self::SUCCESS;
    }
}
