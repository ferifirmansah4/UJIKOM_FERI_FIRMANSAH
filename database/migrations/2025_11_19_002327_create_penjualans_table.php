<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->string('id_pelanggan');
            $table->string('id_produk');
            $table->integer('JumlahProduk');
            $table->decimal('Diskon', 5, 2)->default(0);
            $table->decimal('TotalHarga', 15, 2);
            $table->decimal('NominalBayar', 15, 2);
            $table->date('TanggalPenjualan');
            $table->timestamps();


        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
