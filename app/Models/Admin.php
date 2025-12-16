<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // Quan trọng
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'admin'; // Quan trọng

    protected $fillable = [
        'name', 'email', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}