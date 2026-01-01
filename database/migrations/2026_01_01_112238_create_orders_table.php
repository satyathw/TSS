<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('order', function (Blueprint $table) {
            $table->id('id_order');
            $table->unsignedBigInteger('id_customer');
            $table->decimal('total_harga', 12, 2);
            $table->enum('status_order', ['dikemas','dikirim','diterima']);
            $table->date('tanggal_order');
            $table->time('jam_order');
            $table->text('alamat_kirim');
            $table->date('tgl_bayar');
            $table->enum('status_bayar', ['gagal','berhasil']);
            $table->enum('metode_pembayaran', ['QRIS','Virtual Account','Bank','E-wallet']);
            $table->string('kode_transaksi', 15);
            $table->timestamps();
        
            $table->foreign('id_customer')->references('id_customer')->on('customer')->cascadeOnDelete();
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
