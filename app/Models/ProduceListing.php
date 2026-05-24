<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProduceListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'farmer_phone',
        'crop',
        'quantity',
        'unit',
        'price',
        'currency',
        'status',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'price' => 'decimal:2',
    ];

    /**
     * Get the farmer who created this listing.
     */
    public function farmer()
    {
        return $this->belongsTo(Farmer::class, 'farmer_phone', 'phone');
    }
}

