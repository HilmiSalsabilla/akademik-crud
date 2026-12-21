@extends('layouts.app')

@section('title', 'Edit Transaksi KRS')

@section('content')
<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Form Edit Transaksi KRS</h3>
    </div>

    <form action="{{ route('transaksi.update', $transaksi->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            @include('transaksi.form')
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('transaksi.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
