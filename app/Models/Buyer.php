<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buyer extends Model
{
    protected $fillable = [
        'phone',
        'name',
        'district',
        'village',
        'step',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];
}

