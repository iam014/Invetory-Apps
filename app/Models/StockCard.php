<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockCard extends Model
{
    protected $fillable = [
    'item_id',
    'type',
    'qty',
    'description'
];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}