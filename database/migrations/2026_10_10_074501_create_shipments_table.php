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
       Schema::create('shipments', function (Blueprint $table) {
            $table->id('id'); // Primary Key pengiriman
            $table->unsignedBigInteger('order_id'); // Relasi ke tabel orders
            $table->string('courier_name'); // Nama kurir (Contoh: JNE, J&T, SiCepat)
            $table->string('tracking_number')->nullable(); // Nomor Resi pengiriman
            $table->string('shipping_status')->default('Diproses'); // Status pengiriman: Diproses, Dikirim, Tiba di Tujuan
            $table->dateTime('shipped_date')->nullable(); // Tanggal barang mulai dikirim
            $table->timestamps();

            // Foreign Key yang menghubungkan ke tabel orders
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
