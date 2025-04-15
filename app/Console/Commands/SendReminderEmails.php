<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReminderMail;
use App\Models\User;
use App\Models\Tenant;
use Carbon\Carbon;

class SendReminderEmails extends Command
{
    protected $signature = 'send:reminder-emails';
    protected $description = 'Send reminder emails for 30, 60, and 90 days';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $tenants = Tenant::whereIn('lease_end_date', [
            Carbon::today()->addDays(30)->toDateString(),
            Carbon::today()->addDays(60)->toDateString(),
            Carbon::today()->addDays(90)->toDateString(),
        ])->get();
        // $tenants = Tenant::whereDate('lease_end_date', Carbon::today()->toDateString())->get();

        

        foreach ($tenants as $tenant) {
            $user = $tenant->user; // Access user relation

            if ($user) {
                $reminderData = [
                    // 'name' => $user->name,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'due_date' => $tenant->lease_end_date,
                    'lease_days_left' => $tenant->LeaseLeftDay(),
                ];

                Mail::to($user->email)->send(new ReminderMail($reminderData));
            }
        }

        $this->info('Reminder emails sent successfully!');
    }
}
