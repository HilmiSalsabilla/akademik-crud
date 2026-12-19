@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Mata Kuliah</h3>
    </div>

    <form action="{{ route('mata-kuliah.store') }}" method="POST">
        @csrf

        <div class="card-body">
            @include('mata-kuliah.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('mata-kuliah.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
