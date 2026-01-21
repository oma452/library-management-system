<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'member_id',
        'amount',
        'overdue_days',
        'paid',
        'paid_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid' => 'boolean',
        'paid_date' => 'date',
    ];

    /**
     * Get the transaction associated with the fine.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the member associated with the fine.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Mark fine as paid.
     */
    public function markAsPaid()
    {
        $this->paid = true;
        $this->paid_date = now();
        $this->save();

        // Update member's total fines
        $this->member->decrement('total_fines', $this->amount);
    }

    /**
     * Scope a query to get unpaid fines.
     */
    public function scopeUnpaid($query)
    {
        return $query->where('paid', false);
    }

    /**
     * Scope a query to get paid fines.
     */
    public function scopePaid($query)
    {
        return $query->where('paid', true);
    }
}
