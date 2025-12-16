<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem; // DÒNG NÀY ĐÃ ĐƯỢC THÊM VÀO

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'total_amount',
        'status',
    ];

    public function items()
    {
        // Một đơn hàng có nhiều sản phẩm chi tiết
        return $this->hasMany(OrderItem::class); 
    }
}