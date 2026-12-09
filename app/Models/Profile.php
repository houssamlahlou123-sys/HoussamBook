<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Profile extends Authenticatable
{
    use Notifiable;

    protected $table = 'profiles';

    protected $fillable = [
        'name',
        'email',
        'picture',
        'password',
        'role',
        'date',
        'is_active',
        'remember_token',
        'otp',
    ];

    protected $hidden = [
        'remember_token',
    ];
}
