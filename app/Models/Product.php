<?php

namespace App\Models;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Các cột được phép gán hàng loạt.
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id',
        'sizes',
    ];

    /**
     * Mối quan hệ: Một sản phẩm thuộc về một danh mục.
     */
    public function category()
    {
        // Vì Category ở cùng namespace (App\Models), nên code này là đúng
        return $this->belongsTo(Category::class);
    }
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}