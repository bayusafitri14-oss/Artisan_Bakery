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
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id('Detail_TransaksiID');
            $table->unsignedBigInteger('TransaksiID');
            $table->unsignedBigInteger('ProdukID');
            $table->integer('Jumlah');
            $table->decimal('Harga_Satuan', 10, 2);

            $table->foreign('TransaksiID')
                  ->references('TransaksiID')
                  ->on('transaksis')
                  ->onDelete('cascade');

            $table->foreign('ProdukID')
                  ->references('ProdukID')
                  ->on('produks')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
