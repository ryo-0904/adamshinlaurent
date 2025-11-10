<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemOption extends Model
{
    use HasFactory;

    protected $table = 'item_options';
    protected $fillable = [
        'item_id',
        'color_id',
        'size_id',
        'item_quantity',
        'is_displayable',
        'display_order',
    ];

    public function color()
    {
        return $this->belongsTo(ItemColor::class, 'color_id');
    }

    public function size()
    {
        return $this->belongsTo(ItemSize::class, 'size_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
