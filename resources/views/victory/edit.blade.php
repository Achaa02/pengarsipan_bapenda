@extends('layouts.app')
@section('title', 'Edit Data')
@section('header', 'Edit Data Victory')

@section('content')
    <form action="{{ route('victory.update', $victory->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card shadow-lg rounded-4 p-4">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" class="form-control" value="{{ old('nama_barang', $victory->nama_barang) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_seri" class="form-label">No Seri</label>
                    <input type="text" name="no_seri" id="no_seri" class="form-control" value="{{ old('no_seri', $victory->no_seri) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jumlah_blok" class="form-label">Jumlah Blok</label>
                    <input type="number" name="jumlah_blok" id="jumlah_blok" class="form-control" value="{{ old('jumlah_blok', $victory->jumlah_blok) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="isi_lembar" class="form-label">Isi Lembar</label>
                    <input type="number" name="isi_lembar" id="isi_lembar" class="form-control" value="{{ old('isi_lembar', $victory->isi_lembar) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jumlah_lembar" class="form-label">Jumlah Lembar</label>
                    <input type="number" name="jumlah_lembar" id="jumlah_lembar" class="form-control" value="{{ old('jumlah_lembar', $victory->jumlah_lembar) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nilai_perlembar" class="form-label">Nilai Per Lembar</label>
                    <input type="number" name="nilai_perlembar" id="nilai_perlembar" class="form-control" value="{{ old('nilai_perlembar', $victory->nilai_perlembar) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jumlah_rupiah" class="form-label">Jumlah(Rp.)</label>
                    <input type="number" name="jumlah_rupiah" id="jumlah_rupiah" class="form-control" value="{{ old('jumlah_rupiah', $victory->jumlah_rupiah) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ old('tanggal', $victory->tanggal) }}" required>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('victory.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>
@endsection