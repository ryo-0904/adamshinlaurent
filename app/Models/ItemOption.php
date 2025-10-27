<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemOption extends Model
{
    use HasFactory;

    protected $table = 'item_options';

    public function color()
    {
        return $this->belongsTo(ItemColors::class, 'color_id');
    }

    public function size()
    {
        return $this->belongsTo(ItemSizes::class, 'size_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
