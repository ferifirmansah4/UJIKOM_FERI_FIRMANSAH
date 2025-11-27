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
    Schema::create('detail_penjualans', function (Blueprint $table) {
$table->id();
$table->unsignedBigInteger('id_penjualan');
$table->unsignedBigInteger('id_produk');
$table->integer('JumlahProduk');
$table->decimal('Subtotal', 10, 2);
$table->timestamps();

$table->foreign('id_penjualan')->references('id')->on('penjualans')->onDelete('cascade');
$table->foreign('id_produk')->references('id')->on('produks')->onDelete('cascade');

    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_penjualans');
    }
};
