<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Illuminate\Console\Command;

class CheckOverdueBooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'library:check-overdue';

    /**
     * The console description of the console command.
     *
     * @var string
     */
    protected $description = 'Check for overdue books and update transaction status (FR-12)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for overdue books...');

        // Get all issued transactions that are past due date
        $overdueTransactions = Transaction::where('status', 'issued')
            ->where('due_date', '<', now())
            ->get();

        if ($overdueTransactions->isEmpty()) {
            $this->info('No overdue books found.');
            return 0;
        }

        $count = 0;
        foreach ($overdueTransactions as $transaction) {
            // Update status to overdue
            $transaction->status = 'overdue';
            $transaction->save();
            
            $count++;
            
            $this->line("Book ID {$transaction->book_id} borrowed by Member ID {$transaction->member_id} is overdue.");
        }

        $this->info("Total overdue books: {$count}");
        $this->info('Overdue check completed successfully!');

        return 0;
    }
}
