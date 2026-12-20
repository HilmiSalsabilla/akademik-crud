<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Prodi;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatakuliahController extends Controller
{
    // Menampilkan data mata kuliah
    public function index()
    {
        $matakuliahs = Matakuliah::with([
            'prodi',
            'dosen'
        ])->latest()->get();

        return view('matakuliah.index', compact('matakuliahs'));
    }

    // Form tambah
    public function create()
    {
        $prodis = Prodi::orderBy('nama_prodi')->get();
        $dosens = Dosen::orderBy('nama_dosen')->get();

        return view('matakuliah.create', compact('prodis', 'dosens'));
    }

    // Simpan data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'dosen_id' => 'required|exists:dosens,id',
            'kode_mk' => 'required|max:20|unique:matakuliahs,kode_mk',
            'nama_mk' => 'required|max:100',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:14',
        ]);

        Matakuliah::create($validated);

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil disimpan!');
    }

    // Form edit
    public function edit(Matakuliah $matakuliah)
    {
        $prodis = Prodi::orderBy('nama_prodi')->get();
        $dosens = Dosen::orderBy('nama_dosen')->get();

        return view('matakuliah.edit', compact('matakuliah', 'prodis', 'dosens'));
    }

    // Update data
    public function update(Request $request, Matakuliah $matakuliah)
    {
        $validated = $request->validate([
            'prodi_id' => 'required|exists:prodis,id',
            'dosen_id' => 'required|exists:dosens,id',
            'kode_mk' => [
                'required',
                'max:20',
                Rule::unique('matakuliahs', 'kode_mk')->ignore($matakuliah->id),
            ],
            'nama_mk' => 'required|max:100',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:14',
        ]);

        $matakuliah->update($validated);

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil diperbarui!');
    }

    // Hapus data
    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil dihapus!');
    }
}
