@extends('layouts.app')

@section('title', 'Data Mata Kuliah')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-book"></i> Daftar Mata Kuliah
        </h3>

        <div class="card-tools">
            <a href="{{ route('mata-kuliah.create') }}"
               class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Mata Kuliah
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
                        <th>Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Prodi</th>
                        <th width="17%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mataKuliah as $mk)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $mk->kode_mk }}</td>
                            <td>{{ $mk->nama }}</td>
                            <td>{{ $mk->sks }}</td>
                            <td>{{ $mk->semester }}</td>
                            <td>{{ $mk->prodi }}</td>
                            <td>
                                <a href="{{ route('mata-kuliah.show', $mk->id) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('mata-kuliah.edit', $mk->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('mata-kuliah.destroy', $mk->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data mata kuliah ini?')">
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
                            <td colspan="7" class="text-center">
                                Belum ada data mata kuliah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
