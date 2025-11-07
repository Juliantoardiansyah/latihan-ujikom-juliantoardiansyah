@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="m-0">Data User</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Sample Table</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('detail_transaksi.update', $detail_transaksi->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">id_transaksi</label>
                                <input type="text" class="form-control" name="id_transaksi" value="{{ $detail_transaksi->id_transaksi }}">
                            </div>


                            <div class="mb-3">
                                <label class="form-label">id_produk</label>
                                <input type="text" class="form-control" name="id_produk" value="{{ $detail_transaksi->id_produk }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">jumlah</label>
                                <input type="jumlah" class="form-control" name="jumlah">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">subtotal</label>
                                <input type="subtotal" class="form-control" name="subtotal">
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
