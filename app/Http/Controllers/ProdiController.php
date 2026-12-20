<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdiController extends Controller
{
    // Menampilkan data prodi
    public function index()
    {
        $prodis = Prodi::withCount('matakuliahs')
            ->orderBy('nama_prodi')
            ->get();

        return view('prodi.index', compact('prodis'));
    }

    // Form tambah prodi
    public function create()
    {
        return view('prodi.create');
    }

    // Simpan data prodi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_prodi' => 'required|max:100|unique:prodis,nama_prodi',
        ]);

        Prodi::create($validated);

        return redirect()->route('prodi.index')
            ->with('success', 'Data program studi berhasil ditambahkan!');
    }

    // Form edit prodi
    public function edit(Prodi $prodi)
    {
        return view('prodi.edit', compact('prodi'));
    }

    // Update data prodi
    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate([
            'nama_prodi' => [
                'required',
                'max:100',
                Rule::unique('prodis', 'nama_prodi')->ignore($prodi->id),
            ],
        ]);

        $prodi->update($validated);

        return redirect()->route('prodi.index')
            ->with('success', 'Data program studi berhasil diperbarui!');
    }

    // Hapus prodi
    public function destroy(Prodi $prodi)
    {
        // Prodi yang masih dipakai mata kuliah tidak boleh dihapus
        if ($prodi->matakuliahs()->exists()) {
            return redirect()->route('prodi.index')
                ->with('error', 'Prodi tidak dapat dihapus karena masih memiliki mata kuliah.');
        }

        $prodi->delete();

        return redirect()->route('prodi.index')
            ->with('success', 'Data program studi berhasil dihapus!');
    }
}
