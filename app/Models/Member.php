<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_id',
        'phone',
        'address',
        'membership_date',
        'expiry_date',
        'status',
        'total_fines',
    ];

    protected $casts = [
        'membership_date' => 'date',
        'expiry_date' => 'date',
        'total_fines' => 'decimal:2',
    ];

    /**
     * Get the user that owns the member profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all transactions for the member.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get all fines for the member.
     */
    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    /**
     * Get current active loans.
     */
    public function activeLoans()
    {
        return $this->hasMany(Transaction::class)->where('status', 'issued');
    }

    /**
     * Get overdue loans.
     */
    public function overdueLoans()
    {
        return $this->hasMany(Transaction::class)
            ->where('status', 'overdue')
            ->orWhere(function($query) {
                $query->where('status', 'issued')
                      ->where('due_date', '<', now());
            });
    }

    /**
     * Check if member can borrow books.
     */
    public function canBorrow(): bool
    {
        $maxBooks = config('library.max_books_per_member', 5);
        
        $activeLoansCount = $this->activeLoans()->count();
        $hasUnpaidFines = $this->unpaidFines()->exists();
        $hasOverdueBooks = $this->transactions()
            ->where('status', 'issued')
            ->where('due_date', '<', now())
            ->exists();
        
        return $this->status === 'active' 
            && $activeLoansCount < $maxBooks 
            && !$hasUnpaidFines
            && !$hasOverdueBooks;
    }

    /**
     * Get unpaid fines.
     */
    public function unpaidFines()
    {
        return $this->fines()->where('paid', false);
    }

    /**
     * Check if membership has expired.
     */
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    /**
     * Renew membership for specified years.
     */
    public function renewMembership(int $years = 1): void
    {
        if ($this->expiry_date && $this->expiry_date->isFuture()) {
            // Extend from current expiry date
            $this->expiry_date = $this->expiry_date->addYears((int) $years);
        } else {
            // Set new expiry date from today
            $this->expiry_date = now()->addYears((int) $years);
        }
        
        // Auto-activate if currently expired
        if ($this->status === 'expired') {
            $this->status = 'active';
        }
        
        $this->save();
    }
}
