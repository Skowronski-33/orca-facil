<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'document',
        'email',
        'phone',
        'street',
        'number',
        'city',
        'state'
    ];

    /**
     * Get quotes for the client.
     */
    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    /**
     * Get invoices for the client.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
