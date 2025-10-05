<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Link to users table if authenticated
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->text('delivery_address');
            $table->string('city');
            $table->string('zip_code');
            $table->decimal('subtotal', 8, 2);
            $table->decimal('delivery_fee', 8, 2)->default(0.00);
            $table->decimal('total', 8, 2);
            $table->string('payment_method'); // e.g., 'cod', 'credit'
            $table->string('status')->default('pending'); // e.g., 'pending', 'processing', 'completed', 'cancelled'
            // For mock credit card details (DO NOT store real card details directly in production)
            $table->string('card_number_last_four')->nullable();
            $table->string('card_expiry_date')->nullable();
            $table->string('card_cvv_hash')->nullable(); // HASH CVV if storing, ideally process immediately
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
