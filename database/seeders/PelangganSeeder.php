<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run() :void
{
    Pelanggan::create([
        'NamaPelanggan' => 'Budi Santoso',
        'Alamat' => 'Jl. Melati No. 10',
        'NomorTelepon' => '08123456789'
    ]);
}

}
