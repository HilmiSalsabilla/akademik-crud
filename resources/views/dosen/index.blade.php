@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-chalkboard-teacher"></i> Daftar Dosen
        </h3>

        <div class="card-tools">
            <a href="{{ route('dosen.create') }}"
               class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Dosen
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
                        <th>NIDN</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Email</th>
                        <th>Prodi</th>
                        <th width="17%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($dosen as $dsn)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $dsn->nidn }}</td>
                            <td>{{ $dsn->nama }}</td>
                            <td>{{ $dsn->jenis_kelamin }}</td>
                            <td>{{ $dsn->email ?? '-' }}</td>
                            <td>{{ $dsn->prodi }}</td>
                            <td>
                                <a href="{{ route('dosen.show', $dsn->id) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('dosen.edit', $dsn->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('dosen.destroy', $dsn->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data dosen ini?')">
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
                                Belum ada data dosen.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
