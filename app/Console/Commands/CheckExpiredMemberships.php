<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Member;

class CheckExpiredMemberships extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'members:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and auto-expire members whose membership has ended';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired memberships...');

        $expiredMembers = Member::where('status', '!=', 'expired')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now())
            ->get();

        if ($expiredMembers->isEmpty()) {
            $this->info('No expired memberships found.');
            return 0;
        }

        $count = 0;
        foreach ($expiredMembers as $member) {
            $member->status = 'expired';
            $member->save();
            $count++;
            
            $this->line("✓ Expired: {$member->user->name} ({$member->member_id}) - Expiry date was {$member->expiry_date->format('Y-m-d')}");
        }

        $this->info("\n✅ Successfully expired {$count} member(s).");
        return 0;
    }
}
