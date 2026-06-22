<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [

        'user_id',
        'order_number',
        'grand_total',

        'coupon_code',
        'discount_amount',
        'final_amount',

        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'status',

        'payment_method',
        'payment_status',
        'razorpay_payment_id',
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    public function items()
    {
        return $this->hasMany(
            OrderItem::class
        );
    }
}