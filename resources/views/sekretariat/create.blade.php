@extends('layouts.app')
@section('title', 'Tambah Barang Sekretariat')
@section('header', 'Tambah Barang Baru')

@section('content')
    <div class="container-fluid px-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('sekretariat.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" id="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" value="{{ old('nama_barang') }}" required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_seri" class="form-label">No Seri</label>
                            <input type="text" name="no_seri" id="no_seri" class="form-control @error('no_seri') is-invalid @enderror" value="{{ old('no_seri') }}" required>
                            @error('no_seri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="jumlah_blok" class="form-label">Jumlah Blok</label>
                            <input type="number" name="jumlah_blok" id="jumlah_blok" class="form-control @error('jumlah_blok') is-invalid @enderror" value="{{ old('jumlah_blok') }}" required min="1">
                            @error('jumlah_blok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="isi_lembar" class="form-label">Isi Lembar</label>
                            <input type="number" name="isi_lembar" id="isi_lembar" class="form-control @error('isi_lembar') is-invalid @enderror" value="{{ old('isi_lembar') }}" required min="1">
                            @error('isi_lembar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="jumlah_lembar" class="form-label">Jumlah Lembar</label>
                            <input type="number" name="jumlah_lembar" id="jumlah_lembar" class="form-control @error('jumlah_lembar') is-invalid @enderror" value="{{ old('jumlah_lembar') }}" required min="1">
                            @error('jumlah_lembar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="nilai_perlembar" class="form-label">Nilai Per Lembar</label>
                            <input type="number" name="nilai_perlembar" id="nilai_perlembar" class="form-control @error('nilai_perlembar') is-invalid @enderror" value="{{ old('nilai_perlembar') }}" required min="0">
                            @error('nilai_perlembar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jumlah_rupiah" class="form-label">Jumlah(Rp)</label>
                            <input type="number" name="jumlah_rupiah" id="jumlah_rupiah" class="form-control @error('jumlah_rupiah') is-invalid @enderror" value="{{ old('jumlah_rupiah') }}" required min="0">
                            @error('jumlah_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal') }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mt-4">
                            <a href="{{ route('sekretariat.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Simpan Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection