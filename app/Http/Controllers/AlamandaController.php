<?php

namespace App\Http\Controllers;

use App\Models\Alamanda;
use Illuminate\Http\Request;

class AlamandaController extends Controller
{
    /**
     * Menampilkan daftar barang dengan fitur pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $query = Alamanda::query();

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
        $alamandas = $query->latest()->paginate(10);
        
        return view('alamanda.index', compact('alamandas'));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        return view('alamanda.create');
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

        Alamanda::create($request->all());

        return redirect()->route('alamanda.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit(Alamanda $alamanda)
    {
        return view('alamanda.edit', compact('alamanda'));
    }

    /**
     * Memperbarui data yang sudah ada.
     */
    public function update(Request $request, Alamanda $alamanda)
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

        $alamanda->update($request->all());

        return redirect()->route('alamanda.index')->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Menghapus data.
     */
    public function destroy(Alamanda $alamanda)
    {
        $alamanda->delete();
        return redirect()->route('alamanda.index')->with('success', 'Data berhasil dihapus.');
    }
}
