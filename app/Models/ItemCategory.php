<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemCategory extends Model
{
    use HasFactory;

    protected $table = 'item_categories';

    protected $fillable = [
        'name',
        'is_valid',
    ];

    /**
     * 商品とのリレーション（1対多）
     */
    public function items()
    {
        return $this->hasMany(Item::class, 'category_id');
    }
}
