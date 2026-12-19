@extends('layouts.app')

@section('title', 'Detail Mata Kuliah')

@section('content')
<div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">Detail Data Mata Kuliah</h3>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="25%">Kode MK</th>
                <td>{{ $mataKuliah->kode_mk }}</td>
            </tr>
            <tr>
                <th>Nama Mata Kuliah</th>
                <td>{{ $mataKuliah->nama }}</td>
            </tr>
            <tr>
                <th>SKS</th>
                <td>{{ $mataKuliah->sks }}</td>
            </tr>
            <tr>
                <th>Semester</th>
                <td>{{ $mataKuliah->semester }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>{{ $mataKuliah->prodi }}</td>
            </tr>
        </table>
    </div>

    <div class="card-footer">
        <a href="{{ route('mata-kuliah.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('mata-kuliah.edit', $mataKuliah->id) }}"
           class="btn btn-warning">
            Edit Data
        </a>
    </div>
</div>
@endsection
