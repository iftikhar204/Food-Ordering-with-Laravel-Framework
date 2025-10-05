<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::create('order_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->onDelete('cascade'); // Links to orders table
        $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null'); // Correct table
        $table->string('product_name'); // Preserve name in case product is deleted
        $table->decimal('price', 8, 2); // Price at time of order
        $table->integer('quantity');
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
