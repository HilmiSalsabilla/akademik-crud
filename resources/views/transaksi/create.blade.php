@extends('layouts.app')

@section('title', 'Tambah Transaksi KRS')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Transaksi KRS</h3>
    </div>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <div class="card-body">
            @include('transaksi.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('transaksi.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
