<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id',
    'order_number',
    'total_price',
    'shipping_cost',
    'shipping_address',
    'shipping_city',
    'status',
    'payment_method',
    'payment_token',
    'shipping_code',
    'payment_proof'
])]
class Order extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
