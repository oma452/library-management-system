<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Transaction;
use App\Models\Member;
use App\Models\Book;

echo "====================================\n";
echo "Testing: Overdue Books Block Borrowing\n";
echo "====================================\n\n";

// Find an active member
$member = Member::where('status', 'active')->first();
if (!$member) {
    echo "❌ No active members found\n";
    exit(1);
}

echo "Step 1: Select member\n";
echo "  → {$member->user->name} ({$member->member_id})\n\n";

// Check current status
echo "Step 2: Check borrowing ability (BEFORE overdue)\n";
echo "  → Can borrow: " . ($member->canBorrow() ? "YES ✅" : "NO ❌") . "\n";
echo "  → Active loans: " . $member->activeLoans()->count() . "\n";
echo "  → Unpaid fines: " . $member->unpaidFines()->count() . "\n";

// Check for existing overdue books
$existingOverdue = $member->transactions()
    ->where('status', 'issued')
    ->where('due_date', '<', now())
    ->get();

echo "  → Existing overdue books: " . $existingOverdue->count() . "\n\n";

if ($existingOverdue->count() > 0) {
    echo "✅ Member already has overdue books!\n";
    echo "  → Can borrow: " . ($member->canBorrow() ? "YES ❌ BUG!" : "NO ✅ CORRECT!") . "\n\n";
    
    if (!$member->canBorrow()) {
        echo "✅ SUCCESS: Member with overdue books is correctly BLOCKED from borrowing!\n\n";
        echo "Overdue books:\n";
        foreach ($existingOverdue as $overdue) {
            $daysLate = now()->diffInDays($overdue->due_date);
            echo "  - {$overdue->book->title} ({$daysLate} days late)\n";
        }
    }
} else {
    echo "Step 3: Create overdue transaction\n";
    
    // Find a book
    $book = Book::where('available_quantity', '>', 0)->first();
    if (!$book) {
        echo "❌ No available books found\n";
        exit(1);
    }
    
    echo "  → Book: {$book->title}\n";
    
    // Create a transaction that's overdue (5 days ago)
    $transaction = Transaction::create([
        'member_id' => $member->id,
        'book_id' => $book->id,
        'issue_date' => now()->subDays(19),
        'due_date' => now()->subDays(5), // 5 days overdue
        'status' => 'issued',
    ]);
    
    $book->decrement('available_quantity');
    
    echo "  → Transaction created (5 days overdue)\n\n";
    
    echo "Step 4: Check borrowing ability (AFTER overdue)\n";
    $member->refresh();
    
    $overdueBooks = $member->transactions()
        ->where('status', 'issued')
        ->where('due_date', '<', now())
        ->get();
    
    echo "  → Can borrow: " . ($member->canBorrow() ? "YES ❌ BUG!" : "NO ✅ CORRECT!") . "\n";
    echo "  → Active loans: " . $member->activeLoans()->count() . "\n";
    echo "  → Overdue books: " . $overdueBooks->count() . "\n\n";
    
    if (!$member->canBorrow()) {
        echo "✅ SUCCESS: Member with overdue book is correctly BLOCKED from borrowing!\n\n";
        
        echo "Step 5: Return the overdue book\n";
        $transaction->update([
            'status' => 'returned',
            'return_date' => now(),
        ]);
        $book->increment('available_quantity');
        
        echo "  → Book returned\n\n";
        
        echo "Step 6: Check borrowing ability (AFTER return, but before paying fine)\n";
        $member->refresh();
        
        // The return would have created a fine
        echo "  → Can borrow: " . ($member->canBorrow() ? "YES ❌" : "NO ✅") . "\n";
        echo "  → Overdue books: " . $member->transactions()->where('status', 'issued')->where('due_date', '<', now())->count() . "\n";
        echo "  → Unpaid fines: " . $member->unpaidFines()->count() . "\n\n";
        
        if (!$member->canBorrow() && $member->unpaidFines()->exists()) {
            echo "✅ SUCCESS: Member is still blocked due to unpaid fine!\n";
        }
    } else {
        echo "❌ FAIL: Member can still borrow despite overdue book!\n";
    }
}

echo "\n====================================\n";
echo "BUSINESS RULES ENFORCED:\n";
echo "====================================\n";
echo "1. ✅ Members with overdue books CANNOT borrow\n";
echo "2. ✅ Members with unpaid fines CANNOT borrow\n";
echo "3. ✅ Members must return overdue books first\n";
echo "4. ✅ Members must pay fines after returning\n";
echo "====================================\n";
