@extends('layouts.master')
@section('content')
<div class="container">
    <h3>Edit Transaksi</h3>
    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>ID Transaksi</label>
            <input type="text" name="id_transaksi" class="form-control" value="{{ $transaksi->id_transaksi }}">
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $transaksi->tanggal }}">
        </div>
        <div class="mb-3">
            <label>Total Harga</label>
            <input type="number" name="total_harga" class="form-control" value="{{ $transaksi->total_harga }}">
        </div>
        <div class="mb-3">
            <label>Metode Pembayaran</label>
            <input type="text" name="metode_pembayaran" class="form-control" value="{{ $transaksi->metode_pembayaran }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
