<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_status_id',
        'post_code',
        'order_address',
        'family_name',
        'first_name',
        'before_tax_purchase_price',
        'purchase_price',
        'memo'
    ];

    /**
     * ユーザーとのリレーション
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 注文ステータスとのリレーション
     */
    public function status()
    {
        return $this->belongsTo(OrdersStatus::class, 'order_status_id');
    }

    /**
     * 注文詳細とのリレーション
     */
    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * フルネームを取得
     */
    public function getFullNameAttribute()
    {
        return "{$this->family_name} {$this->first_name}";
    }

    /**
     * 合計金額を取得（必要なら計算で）
     */
    public function getTotalPriceAttribute()
    {
        return $this->details->sum(fn($detail) => $detail->purchase_price * $detail->order_quantity);
    }

}
