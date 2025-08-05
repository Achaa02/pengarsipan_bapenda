<?php

namespace App\Http\Controllers;

use App\Models\Kumdag;
use Illuminate\Http\Request;

class KumdagController extends Controller
{
    /**
     * Menampilkan daftar barang dengan fitur pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $query = Kumdag::query();

        $search = $request->input('search');

        // Memastikan input pencarian adalah string
        if (is_array($search)) {
            $search = implode(' ', $search);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('no_seri', 'like', "%{$search}%");
            });
        }

        // Mengambil data terbaru dengan paginasi 10 item per halaman
        $kumdags = $query->latest()->paginate(10);
        return view('kumdag.index', compact('kumdags'));
    }

    /**
     * Menampilkan form untuk membuat barang baru.
     */
    public function create()
    {
        return view('kumdag.create');
    }

    /**
     * Menyimpan data barang baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string',
            'no_seri' => 'required|string',
            'jumlah_blok' => 'required|integer',
            'isi_lembar' => 'required|integer',
            'jumlah_lembar' => 'required|integer',
            'nilai_perlembar' => 'required|integer',
            'jumlah_rp' => 'required|integer',
            'tanggal' => 'required|date',
        ]);

        Kumdag::create($request->all());

        return redirect()->route('kumdag.index')->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Menampilkan form untuk mengedit barang.
     */
    public function edit(Kumdag $kumdag)
    {
        return view('kumdag.edit', compact('kumdag'));
    }

    /**
     * Memperbarui data barang yang sudah ada.
     */
    public function update(Request $request, Kumdag $kumdag)
    {
        $request->validate([
            'nama_barang' => 'required|string',
            'no_seri' => 'required|string',
            'jumlah_blok' => 'required|integer',
            'isi_lembar' => 'required|integer',
            'jumlah_lembar' => 'required|integer',
            'nilai_perlembar' => 'required|integer',
            'jumlah_rp' => 'required|integer',
            'tanggal' => 'required|date',
        ]);

        $kumdag->update($request->all());

        return redirect()->route('kumdag.index')->with('success', 'Barang berhasil diperbarui');
    }

    /**
     * Menghapus data barang.
     */
    public function destroy(Kumdag $kumdag)
    {
        $kumdag->delete();
        return redirect()->route('kumdag.index')->with('success', 'Barang berhasil dihapus');
    }
}
