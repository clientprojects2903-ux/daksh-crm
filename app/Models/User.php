<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass Assignable Fields
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'status',

        // New CRM Fields
        'joined_on',
        'experience',
        'age',
        'gender',
        'address',
        'comments',
    ];

    /**
     * Hidden Fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Type Casting
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'joined_on' => 'date',
            'status' => 'boolean',
            'password' => 'hashed',
        ];
    }
}
