<?php

namespace App\Http\Controllers;

use App\Models\Pertanian;
use Illuminate\Http\Request;

class PertanianController extends Controller
{
    public function index(Request $request)
    {
        $query = Pertanian::query();

        $search = $request->input('search');

        if (is_array($search)) {
            $search = implode(' ', $search);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('no_seri', 'like', "%{$search}%");
            });
        }

        // CORRECTED: Changed variable name to $alamandas to match the compact() function.
        $pertanians = $query->latest()->paginate(10);
        
        return view('pertanian.index', compact('pertanians'));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        return view('pertanian.create');
    }

    /**
     * Menyimpan data baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255', // Added max length
            'no_seri' => 'required|string|max:255',    // Added max length
            'jumlah_blok' => 'required|integer|min:1',
            'isi_lembar' => 'required|integer|min:1',
            'jumlah_lembar' => 'required|integer|min:1',
            'nilai_perlembar' => 'required|integer|min:0',
            'jumlah_rupiah' => 'required|integer|min:0', // Ensure this is also validated
            'tanggal' => 'required|date',
        ]);

        Pertanian::create($request->all());

        return redirect()->route('pertanian.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit(Pertanian $pertanian)
    {
        return view('pertanian.edit', compact('pertanian'));
    }

    /**
     * Memperbarui data yang sudah ada.
     */
    public function update(Request $request, Pertanian $pertanian)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'no_seri' => 'required|string|max:255',
            'jumlah_blok' => 'required|integer|min:1',
            'isi_lembar' => 'required|integer|min:1',
            'jumlah_lembar' => 'required|integer|min:1',
            'nilai_perlembar' => 'required|integer|min:0',
            'jumlah_rupiah' => 'required|integer|min:0', // Ensure this is validated
            'tanggal' => 'required|date',
        ]);

        $pertanian->update($request->all());

        return redirect()->route('pertanian.index')->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Menghapus data.
     */
    public function destroy(Pertanian $pertanian)
    {
        $pertanian->delete();
        return redirect()->route('pertanian.index')->with('success', 'Data berhasil dihapus.');
    }
}
