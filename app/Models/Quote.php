<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote_number',
        'client_id',
        'user_id',
        'total_amount',
        'discount',
        'tax',
        'status',
        'validity_date',
        'observations'
    ];

    protected $casts = [
        'validity_date' => 'date',
        'total_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
    ];

    /**
     * Get the client that owns the quote.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the user that created the quote.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the items for the quote.
     */
    public function items()
    {
        return $this->hasMany(QuoteItem::class);
    }

    /**
     * Get the invoice associated with the quote.
     */
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    // Accessors for formatting currency values
    public function getFormattedTotalAmountAttribute()
    {
        return 'R$ ' . number_format($this->total_amount, 2, ',', '.');
    }

    public function getFormattedDiscountAttribute()
    {
        return 'R$ ' . number_format($this->discount, 2, ',', '.');
    }

    public function getFormattedTaxAttribute()
    {
        return number_format($this->tax, 2, ',', '.') . '%';
    }
}
