<?php

namespace App\Http\Controllers;

use App\Models\Victory;
use Illuminate\Http\Request;

class VictoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Victory::query();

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
        $victorys = $query->latest()->paginate(10);
        
        return view('victory.index', compact('victorys'));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        return view('victory.create');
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

        Victory::create($request->all());

        return redirect()->route('victory.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit(Victory $victory)
    {
        return view('victory.edit', compact('victory'));
    }

    /**
     * Memperbarui data yang sudah ada.
     */
    public function update(Request $request, Victory $victory)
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

        $victory->update($request->all());

        return redirect()->route('victory.index')->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Menghapus data.
     */
    public function destroy(Victory $victory)
    {
        $victory->delete();
        return redirect()->route('victory.index')->with('success', 'Data berhasil dihapus.');
    }
}
