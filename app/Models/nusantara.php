<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class nusantara extends Model
{
    use HasFactory;

    protected $table = 'nusantaras';

    protected $fillable = [
        'nama_barang',
        'no_seri',
        'jumlah_blok',
        'isi_lembar',
        'jumlah_lembar',
        'nilai_perlembar',
        'jumlah_rupiah',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
