<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Wishlist;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
    ];

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(
            Order::class
        );
    }

    public function wishlists()
    {
        return $this->hasMany(
            Wishlist::class
        );
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
