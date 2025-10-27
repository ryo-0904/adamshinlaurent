<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemImage extends Model
{
    use HasFactory;

    protected $table = 'item_images';

    public function item()
    {
        return $this -> bilongsTo(Item::class, 'item_id');
    }
}
