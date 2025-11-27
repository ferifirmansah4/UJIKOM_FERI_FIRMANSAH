<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'TanggalPenjualan',
        'id_pelanggan',
        'id_produk',
        'JumlahProduk',
        'Diskon',
        'TotalHarga',
        'NominalBayar',

    ];
    public function detail()
{
    return $this->hasMany(DetailPenjualan::class, 'id_penjualan');

}

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
