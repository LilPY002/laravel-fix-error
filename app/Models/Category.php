<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Các cột được phép gán hàng loạt.
     */
    protected $fillable = ['name', 'slug']; 

    /**
     * Mối quan hệ: Một danh mục có nhiều sản phẩm.
     */
    public function products()
    {
        // Đảm bảo Product ở cùng namespace
        return $this->hasMany(Product::class);
    }
}