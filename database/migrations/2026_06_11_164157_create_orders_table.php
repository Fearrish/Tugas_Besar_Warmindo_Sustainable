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
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->string('nomor_antrian');
            $table->integer('total_harga')->default(0);
            $table->enum('tipe_pesanan', ['makan_di_sini', 'bawa_wadah_sendiri', 'bungkus_plastik'])->default('makan_di_sini'); // Sisi sustainable: melacak kemasan ramah lingkungan
            $table->string('status_pembayaran')->default('belum_bayar'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};