<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SekretariatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sekretariats')->insert([
            // Bill Hotel
            ['nama_barang' => 'Bill Hotel', 'no_seri' => '001-500', 'jumlah_blok' => 10, 'isi_lembar' => 50, 'jumlah_lembar' => 500, 'nilai_perlembar' => 0, 'jumlah_rupiah' => 0, 'tanggal' => '2025-01-17'],
            ['nama_barang' => 'Bill Hotel', 'no_seri' => '2101-2500', 'jumlah_blok' => 8, 'isi_lembar' => 50, 'jumlah_lembar' => 400, 'nilai_perlembar' => 0, 'jumlah_rupiah' => 0, 'tanggal' => '2025-03-14'],

            // Sewa Kursi & Gedung
            ['nama_barang' => 'Sewa Kursi Frotline nilai 3.500', 'no_seri' => '001-050', 'jumlah_blok' => 1, 'isi_lembar' => 50, 'jumlah_lembar' => 50, 'nilai_perlembar' => 3500, 'jumlah_rupiah' => 175000, 'tanggal' => '2025-03-14'],
            ['nama_barang' => 'Sewa Kursi Chitose nilai 3.000', 'no_seri' => '001-050', 'jumlah_blok' => 1, 'isi_lembar' => 50, 'jumlah_lembar' => 50, 'nilai_perlembar' => 3000, 'jumlah_rupiah' => 150000, 'tanggal' => '2025-03-14'],
            ['nama_barang' => 'Sewa Gedung Pogombo Nilai 1.000.000', 'no_seri' => '001-050', 'jumlah_blok' => 1, 'isi_lembar' => 50, 'jumlah_lembar' => 50, 'nilai_perlembar' => 1000000, 'jumlah_rupiah' => 50000000, 'tanggal' => '2025-03-14'],
            ['nama_barang' => 'Sewa Gedung Wanita nilai 2.500.000', 'no_seri' => '001-050', 'jumlah_blok' => 1, 'isi_lembar' => 50, 'jumlah_lembar' => 50, 'nilai_perlembar' => 2500000, 'jumlah_rupiah' => 125000000, 'tanggal' => '2025-03-14'],
            ['nama_barang' => 'Sewa Gedung Torulemba nilai 2.000.000', 'no_seri' => '001-050', 'jumlah_blok' => 1, 'isi_lembar' => 50, 'jumlah_lembar' => 50, 'nilai_perlembar' => 2000000, 'jumlah_rupiah' => 100000000, 'tanggal' => '2025-03-14'],
            ['nama_barang' => 'Sewa Tenda kerucut nilai 150.000', 'no_seri' => '001-050', 'jumlah_blok' => 1, 'isi_lembar' => 50, 'jumlah_lembar' => 50, 'nilai_perlembar' => 150000, 'jumlah_rupiah' => 7500000, 'tanggal' => '2025-03-14'],
        ]);
    }
}
