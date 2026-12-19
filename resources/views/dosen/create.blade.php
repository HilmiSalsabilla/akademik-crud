@extends('layouts.app')

@section('title', 'Tambah Dosen')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Dosen</h3>
    </div>

    <form action="{{ route('dosen.store') }}" method="POST">
        @csrf

        <div class="card-body">
            @include('dosen.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('dosen.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
