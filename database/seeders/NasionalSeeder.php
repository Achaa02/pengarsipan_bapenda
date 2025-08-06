<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NasionalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nasionals')->insert([
            [
                'nama_barang'     => 'Bill Hotel',
                'no_seri'         => '601-750',
                'jumlah_blok'     => 3,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 150,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-07-02', // format YYYY-MM-DD
            ],
            [
                'nama_barang'     => 'Bill Hotel',
                'no_seri'         => '1501-2000',
                'jumlah_blok'     => 10,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 500,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-02-28',
            ],
        ]);
    }
}
