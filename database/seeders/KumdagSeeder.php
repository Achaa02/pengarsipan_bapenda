<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KumdagSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kumdags')->insert([
            ['nama_barang' => 'Blanko DPD 069', 'no_seri' => '001 - 500', 'jumlah_blok' => 10, 'isi_lembar' => 50, 'jumlah_lembar' => 0, 'nilai_perlembar' => 0, 'jumlah_rp' => 0, 'tanggal' => '2025-01-30'],
            ['nama_barang' => 'Blanko DPD 069', 'no_seri' => '501-1000', 'jumlah_blok' => 10, 'isi_lembar' => 50, 'jumlah_lembar' => 500, 'nilai_perlembar' => 0, 'jumlah_rp' => 0, 'tanggal' => '2025-03-02'],
            ['nama_barang' => 'Blanko DPD 069', 'no_seri' => '1001-12000', 'jumlah_blok' => 4, 'isi_lembar' => 50, 'jumlah_lembar' => 200, 'nilai_perlembar' => 0, 'jumlah_rp' => 0, 'tanggal' => '2025-03-27'],

            // Ret. Parkir Roda 2 Nilai 2000
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '2001-5000', 'jumlah_blok' => 30, 'isi_lembar' => 100, 'jumlah_lembar' => 3000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 6000000, 'tanggal' => '2025-08-01'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '5001-8000', 'jumlah_blok' => 30, 'isi_lembar' => 100, 'jumlah_lembar' => 3000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 6000000, 'tanggal' => '2025-09-01'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '8001-10000', 'jumlah_blok' => 20, 'isi_lembar' => 100, 'jumlah_lembar' => 2000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 4000000, 'tanggal' => '2025-01-22'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '10001-13000', 'jumlah_blok' => 30, 'isi_lembar' => 100, 'jumlah_lembar' => 3000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 6000000, 'tanggal' => '2025-01-30'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '15001-18000', 'jumlah_blok' => 30, 'isi_lembar' => 100, 'jumlah_lembar' => 3000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 6000000, 'tanggal' => '2025-03-02'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '18001-19000', 'jumlah_blok' => 10, 'isi_lembar' => 100, 'jumlah_lembar' => 1000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 2000000, 'tanggal' => '2025-02-17'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '19001-20000', 'jumlah_blok' => 10, 'isi_lembar' => 100, 'jumlah_lembar' => 1000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 2000000, 'tanggal' => '2025-02-17'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '20001-22000', 'jumlah_blok' => 20, 'isi_lembar' => 100, 'jumlah_lembar' => 2000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 4000000, 'tanggal' => '2025-02-19'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '22001-26000', 'jumlah_blok' => 40, 'isi_lembar' => 100, 'jumlah_lembar' => 4000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 8000000, 'tanggal' => '2025-02-26'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '26001-30000', 'jumlah_blok' => 40, 'isi_lembar' => 100, 'jumlah_lembar' => 4000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 8000000, 'tanggal' => '2025-03-19'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '30001-37000', 'jumlah_blok' => 70, 'isi_lembar' => 100, 'jumlah_lembar' => 7000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 14000000, 'tanggal' => '2025-07-03'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '37001-40000', 'jumlah_blok' => 30, 'isi_lembar' => 100, 'jumlah_lembar' => 3000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 6000000, 'tanggal' => '2025-03-20'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '40001-44000', 'jumlah_blok' => 40, 'isi_lembar' => 100, 'jumlah_lembar' => 4000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 8000000, 'tanggal' => '2024-03-25'],
            ['nama_barang' => 'Ret. Parkir Roda 2 Nilai 2000', 'no_seri' => '45001-47000', 'jumlah_blok' => 20, 'isi_lembar' => 100, 'jumlah_lembar' => 2000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 4000000, 'tanggal' => '2025-03-27'],

            // Karcis Parkir Roda 4 Nilai 4000
            ['nama_barang' => 'Karcis Parkir Roda 4 Nilai 4000', 'no_seri' => '2001-5000', 'jumlah_blok' => 30, 'isi_lembar' => 100, 'jumlah_lembar' => 3000, 'nilai_perlembar' => 4000, 'jumlah_rp' => 12000000, 'tanggal' => '2025-08-01'],
            ['nama_barang' => 'Karcis Parkir Roda 4 Nilai 4000', 'no_seri' => '7001-9000', 'jumlah_blok' => 20, 'isi_lembar' => 100, 'jumlah_lembar' => 2000, 'nilai_perlembar' => 4000, 'jumlah_rp' => 8000000, 'tanggal' => '2025-02-19'],
            ['nama_barang' => 'Ret Parkir Roda 4 Nilai 4000', 'no_seri' => '9001-11000', 'jumlah_blok' => 20, 'isi_lembar' => 100, 'jumlah_lembar' => 2000, 'nilai_perlembar' => 4000, 'jumlah_rp' => 8000000, 'tanggal' => '2024-03-25'],

            // Ret Pelataran Pasar Nilai 2000
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 2000', 'no_seri' => '001-3000', 'jumlah_blok' => 30, 'isi_lembar' => 100, 'jumlah_lembar' => 3000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 6000000, 'tanggal' => '2025-08-01'],
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 2000', 'no_seri' => '3001-4000', 'jumlah_blok' => 10, 'isi_lembar' => 100, 'jumlah_lembar' => 1000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 2000000, 'tanggal' => '2025-09-01'],
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 2000', 'no_seri' => '4001-5000', 'jumlah_blok' => 10, 'isi_lembar' => 100, 'jumlah_lembar' => 1000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 2000000, 'tanggal' => '2025-01-24'],
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 2000', 'no_seri' => '5001-6000', 'jumlah_blok' => 10, 'isi_lembar' => 100, 'jumlah_lembar' => 1000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 2000000, 'tanggal' => '2025-01-30'],
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 2000', 'no_seri' => '6001-9000', 'jumlah_blok' => 30, 'isi_lembar' => 100, 'jumlah_lembar' => 3000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 6000000, 'tanggal' => '2025-03-02'],
            ['nama_barang' => 'Ret Pelayanan Pasar Nilai 2000', 'no_seri' => '9001-11000', 'jumlah_blok' => 20, 'isi_lembar' => 100, 'jumlah_lembar' => 2000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 4000000, 'tanggal' => '2025-02-27'],
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 2000', 'no_seri' => '11001-15000', 'jumlah_blok' => 40, 'isi_lembar' => 100, 'jumlah_lembar' => 4000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 8000000, 'tanggal' => '2025-03-20'],
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 2000', 'no_seri' => '15001-20000', 'jumlah_blok' => 50, 'isi_lembar' => 100, 'jumlah_lembar' => 5000, 'nilai_perlembar' => 2000, 'jumlah_rp' => 10000000, 'tanggal' => '2024-03-25'],

            // Ret Pelataran Pasar Nilai 3000
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 3000', 'no_seri' => '001-1000', 'jumlah_blok' => 10, 'isi_lembar' => 100, 'jumlah_lembar' => 1000, 'nilai_perlembar' => 3000, 'jumlah_rp' => 3000000, 'tanggal' => '2025-08-01'],
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 3000', 'no_seri' => '1001-2000', 'jumlah_blok' => 10, 'isi_lembar' => 100, 'jumlah_lembar' => 1000, 'nilai_perlembar' => 3000, 'jumlah_rp' => 3000000, 'tanggal' => '2025-01-24'],
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 3000', 'no_seri' => '2001-3000', 'jumlah_blok' => 10, 'isi_lembar' => 100, 'jumlah_lembar' => 1000, 'nilai_perlembar' => 3000, 'jumlah_rp' => 3000000, 'tanggal' => '2025-01-30'],
            ['nama_barang' => 'Ret Pelataran Pasar Nilai 3000', 'no_seri' => '3001-4000', 'jumlah_blok' => 10, 'isi_lembar' => 100, 'jumlah_lembar' => 1000, 'nilai_perlembar' => 3000, 'jumlah_rp' => 3000000, 'tanggal' => '2025-03-02'],
        ]);
    }
}
