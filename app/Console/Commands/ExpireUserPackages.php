<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExpireUserPackages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'membership:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Schedule to expire user packages';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Expiring user packages...');

        // Get all user memberships that are expired
        $expiredMemberships = \App\Models\UserMembership::where('expiry_date', '<', now())
            ->where('status', 1)
            ->get();

        foreach ($expiredMemberships as $membership) {
            // Update the status to expired
            $membership->status = 0; // Assuming 0 means expired
            $membership->save();

            // Optionally, you can log or notify the user about the expiration
            $this->info("Expired membership for user ID: {$membership->user_id}, Plan: {$membership->plan_id}");
        }

        $this->info('User packages expiration process completed.');

        return 0; // Indicating success
    }
}
