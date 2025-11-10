<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'item_option_id',
        'order_quantity',
        'before_tax_purchase_price',
        'purchase_price',
    ];

    /**
     * 注文とのリレーション
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * 商品オプション（サイズ・カラーなど）とのリレーション
     */
    public function itemOption()
    {
        return $this->belongsTo(ItemOption::class);
    }

    /**
     * 小計を取得
     */
    public function getSubtotalAttribute()
    {
        return $this->purchase_price * $this->order_quantity;
    }
}
