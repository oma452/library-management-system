<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Transaction;
use App\Models\Member;
use App\Models\Book;
use App\Models\Fine;

echo "====================================\n";
echo "Creating Test Scenario:\n";
echo "Overdue Book → Fine → Block Borrowing\n";
echo "====================================\n\n";

// Find an active member
$member = Member::where('status', 'active')->first();
if (!$member) {
    echo "❌ No active members found\n";
    exit(1);
}

echo "Step 1: Select member\n";
echo "  → {$member->user->name} ({$member->member_id})\n\n";

// Check if member can borrow BEFORE
echo "Step 2: Check borrowing ability (BEFORE fine)\n";
echo "  → Can borrow: " . ($member->canBorrow() ? "YES ✅" : "NO ❌") . "\n";
echo "  → Active loans: " . $member->activeLoans()->count() . "\n";
echo "  → Unpaid fines: " . $member->unpaidFines()->count() . "\n\n";

// Find a book
$book = Book::where('available_quantity', '>', 0)->first();
if (!$book) {
    echo "❌ No available books found\n";
    exit(1);
}

echo "Step 3: Create overdue transaction\n";
echo "  → Book: {$book->title}\n";

// Create a transaction that's overdue (7 days ago)
$transaction = Transaction::create([
    'member_id' => $member->id,
    'book_id' => $book->id,
    'issue_date' => now()->subDays(14),
    'due_date' => now()->subDays(7), // 7 days overdue
    'status' => 'issued',
]);

$book->decrement('available_quantity');

echo "  → Transaction created (7 days overdue)\n\n";

echo "Step 4: Return the overdue book (will create fine)\n";

// Calculate fine before marking as returned
$overdueDays = now()->diffInDays($transaction->due_date);
$finePerDay = config('library.fine_per_day', 1.00);
$fineAmount = $overdueDays * $finePerDay;

echo "  → Overdue days: {$overdueDays}\n";
echo "  → Fine amount: \${$fineAmount}\n";

// Mark as returned
$transaction->update([
    'status' => 'returned',
    'return_date' => now(),
]);

$book->increment('available_quantity');

// Create fine
$fine = Fine::create([
    'transaction_id' => $transaction->id,
    'member_id' => $member->id,
    'amount' => $fineAmount,
    'overdue_days' => $overdueDays,
    'paid' => false,
]);

// Update member's total fines
$member->increment('total_fines', $fineAmount);
$member->refresh();

echo "  → Fine created: \${$fine->amount}\n\n";

echo "Step 5: Check borrowing ability (AFTER fine)\n";
echo "  → Can borrow: " . ($member->canBorrow() ? "YES ❌ BUG!" : "NO ✅ CORRECT!") . "\n";
echo "  → Active loans: " . $member->activeLoans()->count() . "\n";
echo "  → Unpaid fines: " . $member->unpaidFines()->count() . "\n";
echo "  → Total fines amount: \${$member->total_fines}\n\n";

if (!$member->canBorrow()) {
    echo "✅ SUCCESS: Member is correctly BLOCKED from borrowing!\n\n";
    echo "Step 6: Pay the fine\n";
    
    $fine->update([
        'paid' => true,
        'paid_date' => now(),
    ]);
    
    $member->decrement('total_fines', $fine->amount);
    $member->refresh();
    
    echo "  → Fine marked as paid\n";
    echo "  → Member's total fines: \${$member->total_fines}\n\n";
    
    echo "Step 7: Check borrowing ability (AFTER payment)\n";
    echo "  → Can borrow: " . ($member->canBorrow() ? "YES ✅" : "NO ❌") . "\n";
    echo "  → Unpaid fines: " . $member->unpaidFines()->count() . "\n\n";
    
    if ($member->canBorrow()) {
        echo "✅ SUCCESS: Member can borrow again after paying fine!\n";
    }
} else {
    echo "❌ FAIL: Member can still borrow despite unpaid fine!\n";
}

echo "\n====================================\n";
echo "Test Complete\n";
echo "====================================\n";
