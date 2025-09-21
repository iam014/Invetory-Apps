<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Item extends Model
{
       use Notifiable; 
       
    protected $fillable = [
        'name',
        'qty',
        'unit'
    ];
    public function stockCards()
    {
        return $this->hasMany(StockCard::class);
    }
}