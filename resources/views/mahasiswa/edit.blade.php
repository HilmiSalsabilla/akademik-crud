@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Form Edit Mahasiswa</h3>
    </div>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            @include('mahasiswa.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('mahasiswa.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
