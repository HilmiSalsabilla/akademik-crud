@extends('layouts.app')

@section('title', 'Tambah Program Studi')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Program Studi</h3>
    </div>

    <form action="{{ route('prodi.store') }}" method="POST">
        @csrf

        <div class="card-body">
            @include('prodi.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('prodi.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
