<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'price',
        'quantity',
    ];

    // Define relationship with Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Define relationship with MenuItem (assuming you have a MenuItem model)
    public function product()
    {
        return $this->belongsTo(MenuItem::class, 'product_id'); // Or whatever your menu item model is called (e.g., Product, FoodItem)
    }
}
