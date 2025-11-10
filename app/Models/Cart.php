<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'item_id',
        'item_option_id',
        'carts_quantity',
    ];

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'exists:items,id'],
            'color_id' => ['required', 'exists:colors,id'],
            'size_id' => ['required', 'exists:sizes,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function option()
    {
        return $this->belongsTo(ItemOption::class, 'item_option_id')
            ->with(['color', 'size']);
    }
    
    public function itemOption()
    {
        return $this->belongsTo(ItemOption::class);
    }
}
