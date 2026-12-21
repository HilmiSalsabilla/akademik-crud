<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransaksiController extends Controller
{
    // Menampilkan data transaksi KRS
    public function index()
    {
        $transaksis = Transaksi::with([
            'mahasiswa',
            'matakuliah'
        ])->latest()->get();

        return view('transaksi.index', compact('transaksis'));
    }

    // Form tambah
    public function create()
    {
        $mahasiswas = Mahasiswa::orderBy('nim')->get();
        $matakuliahs = Matakuliah::orderBy('kode_mk')->get();

        return view('transaksi.create', compact('mahasiswas', 'matakuliahs'));
    }

    // Simpan data
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->aturan($request),
            $this->pesan()
        );

        // Nilai huruf dihitung otomatis dari nilai angka
        $validated['nilai_huruf'] = Transaksi::konversiHuruf($validated['nilai_angka'] ?? null);

        Transaksi::create($validated);

        return redirect()->route('transaksi.index')
            ->with('success', 'Data transaksi berhasil disimpan!');
    }

    // Form edit
    public function edit(Transaksi $transaksi)
    {
        $mahasiswas = Mahasiswa::orderBy('nim')->get();
        $matakuliahs = Matakuliah::orderBy('kode_mk')->get();

        return view('transaksi.edit', compact('transaksi', 'mahasiswas', 'matakuliahs'));
    }

    // Update data
    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate(
            $this->aturan($request, $transaksi),
            $this->pesan()
        );

        $validated['nilai_huruf'] = Transaksi::konversiHuruf($validated['nilai_angka'] ?? null);

        $transaksi->update($validated);

        return redirect()->route('transaksi.index')
            ->with('success', 'Data transaksi berhasil diperbarui!');
    }

    // Hapus data
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Data transaksi berhasil dihapus!');
    }

    // Aturan validasi (dipakai store dan update)
    private function aturan(Request $request, ?Transaksi $transaksi = null): array
    {
        // Kombinasi mahasiswa + mata kuliah + tahun ajaran harus unik
        $unik = Rule::unique('transaksis', 'matakuliah_id')
            ->where(fn ($query) => $query
                ->where('mahasiswa_id', $request->mahasiswa_id)
                ->where('tahun_ajaran', $request->tahun_ajaran));

        if ($transaksi) {
            $unik->ignore($transaksi->id);
        }

        return [
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'matakuliah_id' => ['required', 'exists:matakuliahs,id', $unik],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => 'required|in:Ganjil,Genap',
            'nilai_angka' => 'nullable|numeric|min:0|max:100',
        ];
    }

    private function pesan(): array
    {
        return [
            'matakuliah_id.unique' => 'Mahasiswa ini sudah mengambil mata kuliah tersebut pada tahun ajaran yang sama.',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
        ];
    }
}
