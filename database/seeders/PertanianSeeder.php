<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PertanianSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pertanians')->insert([
            [
                'nama_barang'     => 'Ret.Pemotongan Hewan',
                'no_seri'         => '001-250',
                'jumlah_blok'     => 5,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 250,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-08-01',
            ],
            [
                'nama_barang'     => 'Ret.pemotongan Hewan',
                'no_seri'         => '251-500',
                'jumlah_blok'     => 5,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 250,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-10-02',
            ],
            [
                'nama_barang'     => 'Ret.Pemeriksaan/Pengobatan Hewan Ternak',
                'no_seri'         => '001-250',
                'jumlah_blok'     => 5,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 250,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-08-01',
            ],
            [
                'nama_barang'     => 'Ret.Pemeriksaan/Pengobatan Hewan Ternak',
                'no_seri'         => '251-500',
                'jumlah_blok'     => 5,
                'isi_lembar'      => 0,
                'jumlah_lembar'   => 0,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-10-02',
            ],
            [
                'nama_barang'     => 'Blanko Lab Kesehatan hewan',
                'no_seri'         => '0001-0150',
                'jumlah_blok'     => 3,
                'isi_lembar'      => 50,
                'jumlah_lembar'   => 150,
                'nilai_perlembar' => 0,
                'tanggal'         => '2025-03-02',
            ],
        ]);
    }
}
