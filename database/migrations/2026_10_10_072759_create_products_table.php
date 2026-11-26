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
        Schema::create('products', function (Blueprint $table) {
            $table->id('id'); // Primary Key
            $table->unsignedBigInteger('category_id'); // Foreign Key
            $table->string('product_name');
            $table->text('description');
            $table->string('brand');
            $table->decimal('price', 12, 2);
            $table->integer('stock_quantity');
            $table->string('size');
            $table->string('image');
            $table->timestamps();

            // Definisi Foreign Key ke tabel categories
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
