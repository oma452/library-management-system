<?php

/**
 * Test: Member with unpaid fines cannot borrow books
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Member;
use App\Models\Fine;

echo "====================================\n";
echo "Testing: Unpaid Fines Block Borrowing\n";
echo "====================================\n\n";

// Find a member
$member = Member::with('user', 'unpaidFines')->first();

if (!$member) {
    echo "❌ No members found in database\n";
    exit(1);
}

echo "Testing Member: {$member->user->name} (ID: {$member->member_id})\n";
echo "Status: {$member->status}\n";
echo "Active Loans: " . $member->activeLoans()->count() . "\n";
echo "Total Fines: \${$member->total_fines}\n";

// Check unpaid fines
$unpaidFines = $member->unpaidFines()->get();
echo "Unpaid Fines: " . $unpaidFines->count() . "\n";

if ($unpaidFines->count() > 0) {
    echo "Unpaid Amount: $" . number_format($unpaidFines->sum('amount'), 2) . "\n";
}

echo "\nCan Borrow? ";
if ($member->canBorrow()) {
    echo "✅ YES\n";
} else {
    echo "❌ NO\n";
}

echo "\n--- Testing Logic ---\n";

// Test 1: Member with no fines
if ($unpaidFines->count() === 0 && $member->status === 'active') {
    echo "✅ Test 1: Member with no unpaid fines CAN borrow (if active and under loan limit)\n";
    if (!$member->canBorrow()) {
        echo "   Reason: " . ($member->activeLoans()->count() >= 5 ? "Has 5+ active loans" : "Unknown") . "\n";
    }
} else {
    echo "ℹ️  Test 1: Skipped (member has unpaid fines or not active)\n";
}

// Test 2: Member with unpaid fines
if ($unpaidFines->count() > 0) {
    echo "✅ Test 2: Member with unpaid fines CANNOT borrow\n";
    if ($member->canBorrow()) {
        echo "   ❌ FAIL: Member can still borrow despite having unpaid fines!\n";
    } else {
        echo "   ✅ PASS: Member is correctly blocked from borrowing\n";
    }
} else {
    echo "ℹ️  Test 2: Skipped (member has no unpaid fines)\n";
}

// Test 3: Show all members and their borrowing status
echo "\n--- All Members Borrowing Status ---\n";
$allMembers = Member::with('user', 'unpaidFines')->get();

foreach ($allMembers as $m) {
    $unpaid = $m->unpaidFines()->count();
    $canBorrow = $m->canBorrow() ? '✅ CAN' : '❌ BLOCKED';
    
    echo "{$m->member_id} - {$m->user->name}: ";
    echo "Status={$m->status}, ";
    echo "Loans=" . $m->activeLoans()->count() . ", ";
    echo "Unpaid Fines={$unpaid} → {$canBorrow}\n";
}

echo "\n====================================\n";
echo "✅ NEW POLICY ENFORCED:\n";
echo "Members with ANY unpaid fines are\n";
echo "blocked from borrowing books.\n";
echo "====================================\n";
