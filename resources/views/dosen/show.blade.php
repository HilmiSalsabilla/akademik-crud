@extends('layouts.app')

@section('title', 'Detail Dosen')

@section('content')
<div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">Detail Data Dosen</h3>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="25%">NIDN</th>
                <td>{{ $dosen->nidn }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $dosen->nama }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $dosen->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $dosen->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>{{ $dosen->prodi }}</td>
            </tr>
        </table>
    </div>

    <div class="card-footer">
        <a href="{{ route('dosen.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('dosen.edit', $dosen->id) }}"
           class="btn btn-warning">
            Edit Data
        </a>
    </div>
</div>
@endsection
