<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'quote_id',
        'client_id',
        'total_amount',
        'issued_date'
    ];

    protected $casts = [
        'issued_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the quote that this invoice belongs to.
     */
    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }

    /**
     * Get the client associated with the invoice.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Accessors for formatting currency values
    public function getFormattedTotalAmountAttribute()
    {
        return 'R$ ' . number_format($this->total_amount, 2, ',', '.');
    }
}
