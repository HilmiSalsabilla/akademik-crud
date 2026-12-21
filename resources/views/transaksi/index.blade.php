@extends('layouts.app')

@section('title', 'Transaksi KRS')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-clipboard-list"></i> Daftar Transaksi KRS
        </h3>

        <div class="card-tools">
            <a href="{{ route('transaksi.create') }}"
               class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Transaksi
            </a>
        </div>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    &times;
                </button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                        <th width="5%">No</th>
                        <th>Tahun Ajaran</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Nilai Angka</th>
                        <th>Nilai Huruf</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksis as $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->tahun_ajaran }} ({{ $t->semester }})</td>
                            <td>{{ $t->mahasiswa->nim }}</td>
                            <td>{{ $t->mahasiswa->nama }}</td>
                            <td>{{ $t->matakuliah->kode_mk }} - {{ $t->matakuliah->nama_mk }}</td>
                            <td>{{ $t->matakuliah->sks }}</td>
                            <td>{{ !is_null($t->nilai_angka) ? number_format($t->nilai_angka, 2) : '-' }}</td>
                            <td>{{ $t->nilai_huruf ?? '-' }}</td>
                            <td>
                                <a href="{{ route('transaksi.edit', $t->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('transaksi.destroy', $t->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Data transaksi belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
