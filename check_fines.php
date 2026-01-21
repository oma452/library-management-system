<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Fine;
use App\Models\Member;

echo "Checking for unpaid fines...\n\n";

$unpaidFines = Fine::where('paid', false)->with('member.user', 'transaction.book')->get();

if ($unpaidFines->count() === 0) {
    echo "No unpaid fines found. Let me check paid fines...\n\n";
    
    $paidFines = Fine::where('paid', true)->with('member.user')->get();
    
    if ($paidFines->count() > 0) {
        echo "Found {$paidFines->count()} paid fine(s):\n";
        foreach ($paidFines as $fine) {
            echo "  - {$fine->member->user->name}: \${$fine->amount} (PAID)\n";
        }
    } else {
        echo "No fines at all in the system.\n";
    }
} else {
    echo "Found {$unpaidFines->count()} unpaid fine(s):\n\n";
    
    foreach ($unpaidFines as $fine) {
        $member = $fine->member;
        echo "Member: {$member->user->name} (ID: {$member->member_id})\n";
        echo "  Book: {$fine->transaction->book->title}\n";
        echo "  Amount: \${$fine->amount}\n";
        echo "  Overdue Days: {$fine->overdue_days}\n";
        echo "  Can Borrow: " . ($member->canBorrow() ? "YES ❌ BUG!" : "NO ✅") . "\n\n";
    }
}
