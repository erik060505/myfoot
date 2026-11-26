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
       Schema::create('orders', function (Blueprint $table) {
            $table->id('id'); // Primary Key
            $table->unsignedBigInteger('customer_id'); // Foreign Key ke users/customer
            $table->dateTime('order_date');
            $table->decimal('total_price', 12, 2);
            $table->string('order_status')->default('Pending'); // Pending, Processing, Shipped, Completed
            $table->timestamps();

            // Foreign Key ke tabel users
            $table->foreign('customer_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
