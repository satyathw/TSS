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
        Schema::create('keranjang_detail', function (Blueprint $table) {
            $table->id('id_keranjang_detail');
            $table->unsignedBigInteger('id_produk');
            $table->integer('jumlah');
            $table->timestamps();
        
            $table->foreign('id_produk')->references('id_produk')->on('produk')->cascadeOnDelete();
        });
    }
    
        /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keranjang_details');
    }
};
