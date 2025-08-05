<?php

namespace App\Http\Controllers;

use App\Models\Sekretariat;
use Illuminate\Http\Request;

class SekretariatController extends Controller
{
    /**
     * Menampilkan daftar barang dengan fitur pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $query = Sekretariat::query();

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

        $sekretariats = $query->latest()->paginate(10);
        return view('sekretariat.index', compact('sekretariats'));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        return view('sekretariat.create');
    }

    /**
     * Menyimpan data baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255', // Added max length
            'no_seri' => 'required|string|max:255',     // Added max length
            'jumlah_blok' => 'required|integer|min:1',
            'isi_lembar' => 'required|integer|min:1',
            'jumlah_lembar' => 'required|integer|min:1',
            'nilai_perlembar' => 'required|integer|min:0',
            'jumlah_rupiah' => 'required|integer|min:0', // Ensure this is also validated
            'tanggal' => 'required|date',
        ]);

        Sekretariat::create($request->all());

        return redirect()->route('sekretariat.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit(Sekretariat $sekretariat)
    {
        return view('sekretariat.edit', compact('sekretariat'));
    }

    /**
     * Memperbarui data yang sudah ada.
     */
    public function update(Request $request, Sekretariat $sekretariat)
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

        $sekretariat->update($request->all());

        return redirect()->route('sekretariat.index')->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Menghapus data.
     */
    public function destroy(Sekretariat $sekretariat)
    {
        $sekretariat->delete();
        return redirect()->route('sekretariat.index')->with('success', 'Data berhasil dihapus.');
    }
}