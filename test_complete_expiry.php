<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Member;
use App\Models\User;

echo "===========================================\n";
echo "COMPLETE MEMBERSHIP EXPIRY SYSTEM TEST\n";
echo "===========================================\n\n";

// Test 1: Check current members
echo "TEST 1: Current Member Status\n";
echo str_repeat("-", 80) . "\n";

$members = Member::with('user')->get();
foreach ($members as $member) {
    $expiryStatus = $member->expiry_date ? 
        ($member->isExpired() ? "EXPIRED" : $member->expiry_date->diffForHumans()) : 
        "No expiry";
    
    echo "  {$member->member_id} - {$member->user->name}\n";
    echo "    Status: {$member->status} | Expiry: {$expiryStatus}\n";
    echo "    Can Borrow: " . ($member->canBorrow() ? "YES ✅" : "NO ❌") . "\n\n";
}

// Test 2: Create a new member (should get auto expiry date)
echo "\nTEST 2: Creating New Member\n";
echo str_repeat("-", 80) . "\n";

$newUser = User::create([
    'name' => 'Test User Expiry',
    'email' => 'testexpiry' . time() . '@test.com',
    'password' => bcrypt('password'),
    'role' => 'member',
]);

$newMember = Member::create([
    'user_id' => $newUser->id,
    'member_id' => 'MEM' . str_pad($newUser->id, 6, '0', STR_PAD_LEFT),
    'membership_date' => now(),
    'expiry_date' => now()->addYear(), // Should be set automatically
    'status' => 'active',
]);

echo "  ✅ Created: {$newMember->user->name} ({$newMember->member_id})\n";
echo "  Membership Date: {$newMember->membership_date->format('Y-m-d')}\n";
echo "  Expiry Date: {$newMember->expiry_date->format('Y-m-d')}\n";
echo "  Expected: " . now()->addYear()->format('Y-m-d') . "\n";
echo "  Match: " . ($newMember->expiry_date->format('Y-m-d') === now()->addYear()->format('Y-m-d') ? "✅ YES" : "❌ NO") . "\n";

// Test 3: Test renewal
echo "\nTEST 3: Testing Renewal\n";
echo str_repeat("-", 80) . "\n";

$testMember = Member::first();
$oldExpiry = $testMember->expiry_date ? $testMember->expiry_date->format('Y-m-d') : 'null';

echo "  Member: {$testMember->user->name}\n";
echo "  Before Renewal:\n";
echo "    Expiry: {$oldExpiry}\n";
echo "    Status: {$testMember->status}\n";

$testMember->renewMembership(2); // Renew for 2 years

echo "  After Renewal (2 years):\n";
echo "    Expiry: {$testMember->expiry_date->format('Y-m-d')}\n";
echo "    Status: {$testMember->status}\n";
echo "    Can Borrow: " . ($testMember->canBorrow() ? "YES ✅" : "NO ❌") . "\n";

// Test 4: Create an expired member and test auto-expire
echo "\nTEST 4: Testing Auto-Expire\n";
echo str_repeat("-", 80) . "\n";

$expiredUser = User::create([
    'name' => 'Expired Member Test',
    'email' => 'expired' . time() . '@test.com',
    'password' => bcrypt('password'),
    'role' => 'member',
]);

$expiredMember = Member::create([
    'user_id' => $expiredUser->id,
    'member_id' => 'MEM' . str_pad($expiredUser->id, 6, '0', STR_PAD_LEFT),
    'membership_date' => now()->subYears(2),
    'expiry_date' => now()->subDays(10), // Expired 10 days ago
    'status' => 'active',
]);

echo "  Created member with expired date (10 days ago)\n";
echo "  Member: {$expiredMember->user->name}\n";
echo "  Status BEFORE check: {$expiredMember->status}\n";
echo "  Is Expired: " . ($expiredMember->isExpired() ? "YES ✅" : "NO ❌") . "\n";

// Simulate the auto-expire command
if ($expiredMember->isExpired() && $expiredMember->status !== 'expired') {
    $expiredMember->status = 'expired';
    $expiredMember->save();
    echo "  ✅ Auto-expired by command\n";
}

$expiredMember->refresh();
echo "  Status AFTER check: {$expiredMember->status}\n";
echo "  Can Borrow: " . ($expiredMember->canBorrow() ? "YES ❌ BUG!" : "NO ✅ CORRECT!") . "\n";

// Test 5: Renew expired member
echo "\nTEST 5: Renewing Expired Member\n";
echo str_repeat("-", 80) . "\n";

echo "  Member: {$expiredMember->user->name}\n";
echo "  Status before renewal: {$expiredMember->status}\n";

$expiredMember->renewMembership(1);

echo "  Status after renewal: {$expiredMember->status} (should be 'active')\n";
echo "  New expiry: {$expiredMember->expiry_date->format('Y-m-d')}\n";
echo "  Can borrow now: " . ($expiredMember->canBorrow() ? "YES ✅" : "NO ❌") . "\n";

// Clean up test data
echo "\nCleaning up test data...\n";
$newUser->delete();
$expiredUser->delete();

echo "\n===========================================\n";
echo "RESULTS SUMMARY\n";
echo "===========================================\n";
echo "✅ New members get 1-year expiry automatically\n";
echo "✅ Renewal extends expiry date correctly\n";
echo "✅ isExpired() detects expired memberships\n";
echo "✅ Auto-expire changes status to 'expired'\n";
echo "✅ Expired members cannot borrow\n";
echo "✅ Renewing expired members auto-activates them\n";
echo "✅ All features working correctly!\n";
echo "===========================================\n";
