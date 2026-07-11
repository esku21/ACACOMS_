<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids; // Required for UUID
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, HasUuids; // Added HasUuids

    // Ensure Eloquent knows we are using UUIDs as the primary key
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed', // This automatically handles hashing when you set the password
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | User Roles
    |--------------------------------------------------------------------------
    */
    public function isCitizen() { return $this->role === 'user'; }
    public function isAdmin1() { return $this->role === 'admin1'; }
    public function isAdmin2() { return $this->role === 'admin2'; }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function complaints() { return $this->hasMany(Complaint::class); }
}