<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlamandaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('alamandas')->insert([
            [
                'nama_barang'    => 'Bill Hotel',
                'no_seri'        => '16.501-16.650',
                'jumlah_blok'    => 3,
                'isi_lembar'     => 50,
                'jumlah_lembar'  => 150,
                'nilai_perlembar'=> 0,
                'tanggal'        => '2025-09-01', // format YYYY-MM-DD
            ],
            [
                'nama_barang'    => 'Bill Hotel',
                'no_seri'        => '1101-1250',
                'jumlah_blok'    => 3,
                'isi_lembar'     => 50,
                'jumlah_lembar'  => 150,
                'nilai_perlembar'=> 0,
                'tanggal'        => '2025-02-24',
            ],
        ]);
    }
}
