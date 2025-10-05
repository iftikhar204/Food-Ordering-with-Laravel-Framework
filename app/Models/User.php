<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = ['name', 'email', 'phone', 'address', 'city', 'zip_code', 'password']; // Add 'password' if you implement auth

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
