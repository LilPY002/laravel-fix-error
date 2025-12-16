<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'image_path'];

    // Quan hệ ngược lại với Product (Một ảnh thuộc về một sản phẩm)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}