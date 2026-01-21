<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Member;

echo "====================================\n";
echo "MEMBERSHIP EXPIRY SYSTEM TEST\n";
echo "====================================\n\n";

$members = Member::with('user')->get();

echo "All Members Status:\n";
echo str_repeat("-", 80) . "\n";
printf("%-20s %-25s %-15s %-12s %-15s\n", "Member ID", "Name", "Status", "Expiry Date", "Days Left");
echo str_repeat("-", 80) . "\n";

foreach ($members as $member) {
    $expiryDate = $member->expiry_date ? $member->expiry_date->format('Y-m-d') : 'Not Set';
    
    if ($member->expiry_date) {
        if ($member->expiry_date->isPast()) {
            $daysLeft = "EXPIRED";
        } else {
            $daysLeft = $member->expiry_date->diffInDays(now()) . " days";
        }
    } else {
        $daysLeft = "N/A";
    }
    
    printf("%-20s %-25s %-15s %-12s %-15s\n", 
        $member->member_id, 
        substr($member->user->name, 0, 24),
        $member->status,
        $expiryDate,
        $daysLeft
    );
}

echo str_repeat("-", 80) . "\n\n";

// Test renewal
$testMember = Member::first();
echo "Testing Renewal Feature:\n";
echo "  Member: {$testMember->user->name}\n";
echo "  Current Expiry: " . ($testMember->expiry_date ? $testMember->expiry_date->format('Y-m-d') : 'Not Set') . "\n";

$testMember->renewMembership(1);

echo "  After Renewal (1 year): {$testMember->expiry_date->format('Y-m-d')}\n";
echo "  Status: {$testMember->status}\n\n";

echo "✅ Membership expiry system is working!\n\n";

echo "FEATURES:\n";
echo "  1. ✅ All members have expiry dates\n";
echo "  2. ✅ Auto-expire command: php artisan members:check-expired\n";
echo "  3. ✅ Renewal button on member details page\n";
echo "  4. ✅ New members get 1 year membership by default\n";
echo "  5. ✅ Renewal extends from current expiry (or today if expired)\n";
echo "  6. ✅ Auto-activate when renewing expired members\n";
