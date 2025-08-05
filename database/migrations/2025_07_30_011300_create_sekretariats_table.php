<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sekretariats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('no_seri')->nullable();
            $table->integer('jumlah_blok')->nullable();
            $table->integer('isi_lembar')->nullable();
            $table->integer('jumlah_lembar')->nullable();
            $table->bigInteger('nilai_perlembar')->nullable();
            $table->bigInteger('jumlah_rupiah')->nullable();
            $table->date('tanggal')->nullable();
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('sekretariats');
    }
};
