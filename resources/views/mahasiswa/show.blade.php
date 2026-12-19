@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">Detail Data Mahasiswa</h3>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="25%">NIM</th>
                <td>{{ $mahasiswa->nim }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $mahasiswa->nama }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $mahasiswa->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th>Tempat Lahir</th>
                <td>{{ $mahasiswa->tempat_lahir }}</td>
            </tr>
            <tr>
                <th>Tanggal Lahir</th>
                <td>{{ \Carbon\Carbon::parse($mahasiswa->tgl_lahir)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>{{ $mahasiswa->prodi }}</td>
            </tr>
        </table>
    </div>

    <div class="card-footer">
        <a href="{{ route('mahasiswa.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}"
           class="btn btn-warning">
            Edit Data
        </a>
    </div>
</div>
@endsection
