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
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->unsignedBigInteger('id_penjual');
            $table->string('nama_produk', 150);
            $table->decimal('harga', 12, 2);
            $table->integer('stok');
            $table->string('foto', 255)->nullable();
            $table->string('kategori', 50);
            $table->timestamps();
        
            $table->foreign('id_penjual')->references('id_penjual')->on('penjual')->cascadeOnDelete();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
