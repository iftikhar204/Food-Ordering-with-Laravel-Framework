<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description', 'price', 'image', 'category'];

    // If a product can be part of many order items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
