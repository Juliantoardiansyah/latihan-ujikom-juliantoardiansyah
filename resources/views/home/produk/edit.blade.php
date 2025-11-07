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
                        <form action="{{ route('produk.update', $produk->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">id_produk</label>
                                <input type="text" class="form-control" name="id_produk" value="{{ $produk->id_produk }}">
                            </div>


                            <div class="mb-3">
                                <label class="form-label">nama_produk</label>
                                <input type="text" class="form-control" name="nama_produk" value="{{ $produk->nama_produk }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">ukuran</label>
                                <input type="ukuran" class="form-control" name="ukuran" value="{{ $produk->ukuran }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">warna</label>
                                <input type="warna" class="form-control" name="warna" value="{{ $produk->warna }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">harga</label>
                                <input type="harga" class="form-control" name="harga" value="{{ $produk->harga }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">stok</label>
                                <input type="stok" class="form-control" name="stok" value="{{ $produk->stok }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">diskon</label>
                                <input type="diskon" class="form-control" name="diskon" value="{{ $produk->diskon }}">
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
