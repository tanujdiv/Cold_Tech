<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductButton extends Model
{
    protected $fillable = [
        'product_id',
        'button_name',
        'target_product_id'
    ];

    public function targetProduct()
    {
        return $this->belongsTo(Product::class, 'target_product_id');
    }
}
