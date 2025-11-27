<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{

    protected $table = 'detail_penjualans';

    protected $fillable = [
        'id_penjualan',
        'id_produk',
        'JumlahProduk',
        'Subtotal',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan','id');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk','id');
    }


}
