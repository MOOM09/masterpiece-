<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasVisitJordanUserRelations;

    protected $fillable = [
        'first_name',
        'last_name',
        'country',
        'avatar',
        'email',
        'phone',
        'password',
        'preferred_language',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Full Name Accessor
    public function getNameAttribute(): string
    {
        return $this->first_name.' '.$this->last_name;
    }

    // Role Methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // Verification Method
    public function isFullyVerified(): bool
    {
         // TODO: Restore mandatory traveler OTP verification after the demo.
        if (app()->environment('local') && $this->isUser()) {
            return true;
        }

        return $this->email_verified_at !== null
            && $this->phone_verified_at !== null;
    }
}
