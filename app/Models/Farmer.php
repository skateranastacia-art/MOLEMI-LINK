<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone',
        'name',
        'village',
        'omang_no',
        'pin',
    ];

    //Hide pin from any JSON serialization
    protected $hidden = ['pin'];    

    /**
     * Get the produce listings for this farmer.
     */
    public function produceListings()
    {
        return $this->hasMany(ProduceListing::class, 'farmer_phone', 'phone');
    }
}
