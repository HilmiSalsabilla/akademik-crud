@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Mahasiswa</h3>
    </div>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <div class="card-body">
            @include('mahasiswa.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('mahasiswa.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
