<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
    'order_id',
    'product_id',
    'product_name',
    'quantity',
    'price',
    'size',
];
public function order()
{
    // Một chi tiết đơn hàng thuộc về một đơn hàng duy nhất
    return $this->belongsTo(Order::class); 
}
}
