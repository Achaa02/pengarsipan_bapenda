<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kumdag extends Model
{
    use HasFactory;

    // FIX: Gunakan string, bukan array
    protected $table = 'kumdags';

    protected $fillable = [
        'nama_barang',
        'no_seri',
        'jumlah_blok',
        'isi_lembar',
        'jumlah_lembar',
        'nilai_perlembar',
        'jumlah_rp',
        'tanggal',
    ];
}
