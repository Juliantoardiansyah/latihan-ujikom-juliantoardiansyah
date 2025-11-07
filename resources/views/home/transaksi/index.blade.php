@extends('layouts.master')
@section('content')
<div class="container-fluid">
    <div class="panel panel-headline">
        <div class="panel-heading">
            <h3 class="panel-title">Data Transaksi</h3>
        </div>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h3 class="panel-title">
                Daftar Transaksi
                <a class="btn btn-primary" href="{{ route('transaksi.create') }}">Tambah Data</a>
            </h3>
        </div>
        <div class="panel-body no-padding">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Metode Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $t->id_transaksi }}</td>
                        <td>{{ $t->tanggal }}</td>
                        <td>{{ $t->total_harga }}</td>
                        <td>{{ $t->metode_pembayaran }}</td>
                        <td>
                            <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
