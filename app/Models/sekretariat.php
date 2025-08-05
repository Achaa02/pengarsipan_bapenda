<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sekretariat extends Model
{
    use HasFactory;

    protected $table = 'sekretariats';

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
