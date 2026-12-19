@extends('layouts.app')

@section('title', 'Edit Dosen')

@section('content')
<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Form Edit Dosen</h3>
    </div>

    <form action="{{ route('dosen.update', $dosen->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            @include('dosen.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('dosen.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
