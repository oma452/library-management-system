<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'isbn',
        'title',
        'author',
        'category',
        'publisher',
        'publication_year',
        'rack_number',
        'total_quantity',
        'available_quantity',
        'description',
        'cover_image',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'total_quantity' => 'integer',
        'available_quantity' => 'integer',
    ];

    /**
     * Get all transactions for the book.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get active loans for the book.
     */
    public function activeLoans()
    {
        return $this->hasMany(Transaction::class)->where('status', 'issued');
    }

    /**
     * Check if book is available for borrowing.
     */
    public function isAvailable(): bool
    {
        return $this->available_quantity > 0;
    }

    /**
     * Decrease available quantity when book is issued.
     */
    public function decreaseQuantity()
    {
        if ($this->available_quantity > 0) {
            $this->decrement('available_quantity');
            return true;
        }
        return false;
    }

    /**
     * Increase available quantity when book is returned.
     */
    public function increaseQuantity()
    {
        if ($this->available_quantity < $this->total_quantity) {
            $this->increment('available_quantity');
            return true;
        }
        return false;
    }

    /**
     * Scope a query to search books.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
            ->orWhere('author', 'like', "%{$search}%")
            ->orWhere('isbn', 'like', "%{$search}%")
            ->orWhere('category', 'like', "%{$search}%");
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope a query to get available books.
     */
    public function scopeAvailable($query)
    {
        return $query->where('available_quantity', '>', 0);
    }
}
