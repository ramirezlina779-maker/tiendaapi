<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    // Relación inversa: un producto puede estar en muchas órdenes
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_product')
                    ->withPivot('price', 'cantidad')
                    ->withTimestamps();
    }
}
