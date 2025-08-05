<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('kumdags', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('no_seri');
            $table->integer('jumlah_blok');
            $table->integer('isi_lembar');
            $table->integer('jumlah_lembar');
            $table->integer('nilai_perlembar');
            $table->bigInteger('jumlah_rp');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kumdags');
    }
};
