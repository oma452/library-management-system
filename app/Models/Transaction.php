<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'book_id',
        'issue_date',
        'due_date',
        'return_date',
        'status',
        'fine_amount',
        'fine_paid',
        'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'fine_amount' => 'decimal:2',
        'fine_paid' => 'boolean',
    ];

    /**
     * Get the member that owns the transaction.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the book that was borrowed.
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Get the fine associated with the transaction.
     */
    public function fine()
    {
        return $this->hasOne(Fine::class);
    }

    /**
     * Check if transaction is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status === 'issued' && Carbon::parse($this->due_date)->isPast();
    }

    /**
     * Calculate fine for overdue book.
     */
    public function calculateFine(): float
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        $overdueDays = Carbon::parse($this->due_date)->diffInDays(Carbon::now());
        $finePerDay = config('library.fine_per_day', 1.00);
        
        return $overdueDays * $finePerDay;
    }

    /**
     * Get overdue days.
     */
    public function getOverdueDays(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        return Carbon::parse($this->due_date)->diffInDays(Carbon::now());
    }

    /**
     * Mark as returned.
     */
    public function markAsReturned()
    {
        $this->return_date = Carbon::now();
        $this->status = 'returned';
        
        if ($this->isOverdue()) {
            $this->fine_amount = $this->calculateFine();
        }
        
        $this->save();
    }

    /**
     * Scope a query to get overdue transactions.
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'issued')
            ->where('due_date', '<', Carbon::now());
    }

    /**
     * Scope a query to get active transactions.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'issued');
    }
}
