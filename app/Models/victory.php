<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class victory extends Model
{
    use HasFactory;

    protected $table = 'victorys';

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
