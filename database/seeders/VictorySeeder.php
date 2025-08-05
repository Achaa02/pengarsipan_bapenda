<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VictorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('victorys')->insert([
            [
                'nama_barang'     => 'Bill Hotel',
                'no_seri'         => '16.301-16.350',
                'jumlah_blok'     => 1,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 50,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-06-01', // dari 01/06/2025
            ],
        ]);
    }
}
