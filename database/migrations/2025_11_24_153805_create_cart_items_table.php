<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cart_id')
                ->constrained('carts')
                ->cascadeOnDelete(); // Delete items when cart is deleted

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete(); // Prevent deleting products used in carts

            $table->unsignedInteger('quantity'); // Quantity of product
            $table->decimal('price', 10, 2); // Price snapshot when added to cart

            $table->timestamps();

            $table->unique(['cart_id', 'product_id']); // One row per product in cart
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
