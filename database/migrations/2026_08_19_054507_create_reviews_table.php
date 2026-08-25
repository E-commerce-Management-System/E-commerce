<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('order_item_id')->nullable()->constrained('order_items')->onDelete('set null');
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->string('image')->nullable();
            $table->boolean('verified_purchase')->default(false);
            $table->unique(['product_id', 'customer_id']);
            $table->index(['product_id', 'rating']);
            $table->standardColumns();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};