<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'phone',
        'delivery_address',
        'city',
        'zip_code',
        'subtotal',
        'delivery_fee',
        'total',
        'payment_method',
        'status',
        'card_number_last_four',
        'card_expiry_date',
        'card_cvv_hash', // Only if you hash and store for mock payment validation
    ];

    // Define relationship with OrderItem
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Define relationship with User (optional, if you have a User model)
    public function user()
    {
        return $this->belongsTo(User::class); // Assuming App\Models\User exists
    }

    // Cast delivery_address to array/json for easier handling in frontend
    protected $casts = [
        // This cast assumes delivery_address in the DB is a single TEXT column.
        // If you want to store address components as separate columns, remove this cast
        // and adjust your form handling / display accordingly.
        // For professional purposes, consider separate columns for address, city, zip etc.
        // For this example, we will treat delivery_address in the DB as the full string.
        // If you intended to store a JSON object in 'delivery_address' field, change migration type to JSON.
        // For now, removing this cast as the migration stores them as individual strings.
    ];
}
