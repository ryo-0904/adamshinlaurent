<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ItemCategory;
use App\Models\ItemImage;
use App\Models\ItemOption;

class Item extends Model
{
    use HasFactory;

    protected $table = 'items';

    // 商品画像とのリレーション
    public function images()
    {
        return $this->hasMany(ItemImage::class, 'item_id');
    }

    // 商品カテゴリとのリレーション
    public function category()
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }

    // 商品オプション（サイズ・カラーなど）
    public function options()
    {
        return $this->hasMany(ItemOption::class, 'item_id');
    }

    /**
     * 一括代入を許可するカラム
     */
    protected $fillable = [
        'name',
        'sales_price',
        'price',
        'before_tax_price',
        'published_date',
        'display_end_date',
        'image_path',
        'is_displayable',
        'description',
        'memo',
        'category_id',
        'item_sex',
    ];

    /**
     * 表示可能なアイテムだけを取得するスコープ
     * これで Item::displayable()->get() のように使える
     */
    public function scopeDisplayable($query)
    {
        return $query->where('is_displayable', true);
    }

    /**
     * 金額フォーマット
     * Blade側で $item->formatted_price と書けるようにする
     */
    public function getFormattedSalesPriceAttribute()
    {
        return '¥' . number_format($this->sales_price) . '（税込）';
    }

}
