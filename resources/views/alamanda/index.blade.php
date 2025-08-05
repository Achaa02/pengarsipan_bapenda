@extends('layouts.app')

@section('title', 'Daftar Barang Kumdag')
@section('header', 'Data Barang Kumdag')

@push('styles')
    <style>
        .action-buttons .btn {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            font-size: 0.8rem;
        }

        .table-bordered {
            border-color: #dee2e6;
        }
        .table-bordered th, .table-bordered td {
            border-color: #dee2e6;
        }
        .table thead th {
            border-bottom-width: 2px;
        }
    </style>
@endpush

@section('content')
    <div class="container py-4">
        {{-- Header dan Tombol Tambah Barang --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 text-primary fw-bold">Hotel Alamanda</h4>
            <a href="{{ route('alamanda.create') }}" class="btn btn-primary d-flex align-items-center shadow-sm py-2 px-4 rounded-pill">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Barang
            </a>
        </div>
        
        {{-- Form Pencarian dan Filter --}}
        <div class="card shadow-lg mb-4 rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('alamanda.index') }}" method="GET">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama barang atau no seri..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                        </div>
                        <div class="col-12 col-md-3 d-flex justify-content-end align-items-center">
                            @if(request('search'))
                                <div class="d-flex align-items-center flex-grow-1 justify-content-end">
                                    <span class="text-muted small me-2 text-truncate" style="max-width: 150px;">
                                        Hasil untuk: <strong class="text-dark">{{ request('search') }}</strong>
                                    </span>
                                    <a href="{{ route('alamanda.index') }}" class="btn btn-sm btn-outline-danger rounded-pill">
                                        <i class="bi bi-x-lg"></i> Reset
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Data Barang --}}
        <div class="card shadow-lg rounded-4">
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered mb-0">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="text-center fw-bold" style="width: 50px;">No</th>
                            <th class="fw-bold">Nama Barang & No Seri</th>
                            <th class="text-center fw-bold">Jumlah Blok</th>
                            <th class="text-center fw-bold">Jumlah Lembar</th>
                            <th class="text-center fw-bold">Nilai/Lembar</th>
                            <th class="text-end fw-bold">Jumlah (Rp.)</th>
                            <th class="text-center fw-bold">Tanggal</th>
                            <th class="text-center fw-bold" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alamandas as $item)
                            <tr class="align-middle">
                                <td class="text-center text-muted">{{ $loop->iteration + ($alamandas->currentPage() - 1) * $alamandas->perPage() }}</td>
                                <td>
                                    <strong class="text-dark">{{ $item->nama_barang }}</strong><br>
                                    <span class="text-muted small">No Seri: {{ $item->no_seri }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="badge bg-secondary text-white-emphasis">{{ $item->jumlah_blok }} Blok</div>
                                    <small class="d-block text-muted">({{ number_format($item->isi_lembar, 0, ',', '.') }} Lembar)</small>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold text-dark">{{ number_format($item->jumlah_lembar, 0, ',', '.') }} Lembar</span>
                                </td>
                                <td class="text-center fw-bold text-success">
                                    @if($item->nilai_perlembar !== null)
                                        Rp {{ number_format($item->nilai_perlembar, 0, ',', '.') }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    Rp {{ number_format($item->jumlah_rupiah ?? 0, 0, ',', '.') }} 
                                </td>
                                <td class="text-center text-muted">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('alamanda.edit', $item->id) }}" 
                                        class="btn btn-warning btn-sm px-2 py-1" 
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('alamanda.destroy', $item->id) }}" 
                                            method="POST" 
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')" 
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-danger btn-sm px-2 py-1" 
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-box-seam fs-1 text-secondary mb-3"></i>
                                        @if(request('search'))
                                            <h5 class="fw-bold text-dark">Tidak ditemukan hasil untuk pencarian "<strong>{{ request('search') }}</strong>"</h5>
                                            <p class="text-muted mb-4">Coba kata kunci lain atau tampilkan semua data.</p>
                                            <a href="{{ route('alamanda.index') }}" class="btn btn-outline-primary mt-3">
                                                Tampilkan Semua
                                            </a>
                                        @else
                                            <h5 class="fw-bold text-dark">Belum ada data </h5>
                                            <p class="text-muted mb-4">Mulai dengan menambahkan data.</p>
                                            <a href="{{ route('alamanda.create') }}" class="btn btn-success mt-3 shadow-sm rounded-pill">
                                                <i class="bi bi-plus-circle me-2"></i> Tambah Data
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($alamandas->hasPages())
                <div class="card-footer bg-white d-flex justify-content-center py-3 rounded-bottom-4">
                    {{ $alamandas->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endpush
