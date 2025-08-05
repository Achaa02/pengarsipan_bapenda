<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NusantaraSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nusantaras')->insert([
            [
                'nama_barang'     => 'Bill Hotel',
                'no_seri'         => '16.351-16.500',
                'jumlah_blok'     => 3,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 150,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-08-01', // dari 01/08/2025
            ],
            [
                'nama_barang'     => 'Bill Hotel',
                'no_seri'         => '1351-1500',
                'jumlah_blok'     => 3,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 150,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-05-03', // dari 03/05/2025
            ],
        ]);
    }
}
