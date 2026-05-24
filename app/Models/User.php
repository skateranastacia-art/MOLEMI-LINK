<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */

    
    protected $fillable = [
        
        'name',
        'email',
        'phone',
        'district',
        'user_type',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'ussd_pin',
        'remember_token',
        'verification_code'
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'is_verified' => 'boolean',
            'password' => 'hashed',
        ];
    }
    
    /**
     * Get the farmer profile associated with the user.
     */
    public function farmerProfile()
    {
        return $this->hasOne(FarmerProfile::class);
    }
    
    /**
     * Check if user registered via USSD
     */
    public function isUssdUser(): bool
    {
        return $this->registration_method === 'ussd';
    }
    
    /**
     * Check if user is a farmer
     */
    public function isFarmer(): bool
    {
        return $this->role === 'farmer';
    }

    /**
 * Get user initials for avatar display
 */
public function initials()
{
    return collect(explode(' ', $this->name))
        ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
        ->take(2)
        ->implode('');
}
}