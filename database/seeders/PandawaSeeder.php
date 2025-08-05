<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PandawaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pandawas')->insert([
            [
                'nama_barang'     => 'Bill Hotel',
                'no_seri'         => '16.151-16.300',
                'jumlah_blok'     => 3,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 150,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-06-01', // dari 01/06/2025
            ],
            [
                'nama_barang'     => 'Bill Hotel',
                'no_seri'         => '751-850',
                'jumlah_blok'     => 2,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 100,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-12-02', // dari 02/12/2025
            ],
            [
                'nama_barang'     => 'Bill Hotel',
                'no_seri'         => '2001-2100',
                'jumlah_blok'     => 2,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 100,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-10-03', // dari 03/10/2025
            ],
        ]);
    }
}
