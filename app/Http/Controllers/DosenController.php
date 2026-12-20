<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    // Menampilkan data dosen
    public function index()
    {
        $dosens = Dosen::withCount('matakuliahs')
            ->orderBy('nama_dosen')
            ->get();

        return view('dosen.index', compact('dosens'));
    }

    // Form tambah dosen
    public function create()
    {
        return view('dosen.create');
    }

    // Simpan data dosen
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn' => 'required|max:20|unique:dosens,nidn',
            'nama_dosen' => 'required|max:100',
        ]);

        Dosen::create($validated);

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan!');
    }

    // Form edit dosen
    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', compact('dosen'));
    }

    // Update data dosen
    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nidn' => [
                'required',
                'max:20',
                Rule::unique('dosens', 'nidn')->ignore($dosen->id),
            ],
            'nama_dosen' => 'required|max:100',
        ]);

        $dosen->update($validated);

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui!');
    }

    // Hapus dosen
    public function destroy(Dosen $dosen)
    {
        // Dosen yang masih mengampu mata kuliah tidak boleh dihapus
        if ($dosen->matakuliahs()->exists()) {
            return redirect()->route('dosen.index')
                ->with('error', 'Dosen tidak dapat dihapus karena masih mengampu mata kuliah.');
        }

        $dosen->delete();

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil dihapus!');
    }
}
