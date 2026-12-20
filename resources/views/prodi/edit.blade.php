@extends('layouts.app')

@section('title', 'Edit Program Studi')

@section('content')
<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Form Edit Program Studi</h3>
    </div>

    <form action="{{ route('prodi.update', $prodi->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            @include('prodi.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('prodi.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
