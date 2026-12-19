@extends('layouts.app')

@section('title', 'Edit Mata Kuliah')

@section('content')
<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Form Edit Mata Kuliah</h3>
    </div>

    <form action="{{ route('mata-kuliah.update', $mataKuliah->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            @include('mata-kuliah.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('mata-kuliah.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
