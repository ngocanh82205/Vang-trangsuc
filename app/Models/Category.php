<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_id',
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Lấy tất cả ID của danh mục hiện tại và tất cả các danh mục con, cháu cấp dưới.
     */
    public function getAllCategoryIds(): array
    {
        $ids = [$this->id];
        foreach ($this->children as $child) {
            $ids = array_merge($ids, $child->getAllCategoryIds());
        }
        return $ids;
    }

    /**
     * Tổng số lượng sản phẩm thuộc danh mục này và tất cả các danh mục con cháu.
     */
    public function getTotalProductsCountAttribute(): int
    {
        $allIds = $this->getAllCategoryIds();
        return Product::whereIn('category_id', $allIds)->count();
    }
}
