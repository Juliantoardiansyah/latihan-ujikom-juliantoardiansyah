<?php
use App\Http\Controllers\KasirController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\Detail_transaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});




Route::get('/', [DashboardController::class, 'index'])->name('Dashboard');


Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::get('/kasir/tambah', [KasirController::class, 'create'])->name('kasir.create');
Route::post('/kasir/simpan', [KasirController::class, 'store'])->name('kasir.store');
Route::get('/kasir/edit/{id}', [KasirController::class, 'edit'])->name('kasir.edit');
Route::post('/kasir/update/{id}', [KasirController::class, 'update'])->name('kasir.update');
Route::get('/kasir/hapus/{id}', [KasirController::class, 'destroy'])->name('kasir.destroy');

Route::get('/customer', [CustomerController::class, 'index'])->name('customer.index');
Route::get('/customer/tambah', [CustomerController::class, 'create'])->name('customer.create');
Route::post('/customer/simpan', [CustomerController::class, 'store'])->name('customer.store');
Route::get('/customer/edit/{id}', [CustomerController::class, 'edit'])->name('customer.edit');
Route::post('/customer/update/{id}', [CustomerController::class, 'update'])->name('customer.update');
Route::delete('/customer/hapus/{id}', [CustomerController::class, 'destroy'])->name('customer.destroy');

Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/kategori/tambah', [KategoriController::class, 'create'])->name('kategori.create');
Route::post('/kategori/simpan', [KategoriController::class, 'store'])->name('kategori.store');
Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit'])->name('kategori.edit');
Route::post('/kategori/update/{id}', [KategoriController::class, 'update'])->name('kategori.update');
Route::delete('/kategori/hapus/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/tambah', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk/simpan', [ProdukController::class, 'store'])->name('produk.store');
Route::get('/produk/edit/{id}', [ProdukController::class, 'edit'])->name('produk.edit');
Route::post('/produk/update/{id}', [ProdukController::class, 'update'])->name('produk.update');
Route::delete('/produk/hapus/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::get('/transaksi/tambah', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('/transaksi/simpan', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/transaksi/edit/{id}', [TransaksiController::class, 'edit'])->name('transaksi.edit');
Route::put('/transaksi/update/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
Route::delete('/transaksi/hapus/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

Route::get('/detail_transaksi', [Detail_transaksiController::class, 'index'])->name('detail_transaksi.index');
Route::get('/detail_transaksi/tambah', [Detail_transaksiController::class, 'create'])->name('detail_transaksi.create');
Route::post('/detail_transaksi/simpan', [Detail_transaksiController::class, 'store'])->name('detail_transaksi.store');
Route::get('/detail_transaksi/edit/{id}', [Detail_transaksiController::class, 'edit'])->name('detail_transaksi.edit');
Route::put('/detail_transaksi/update/{id}', [Detail_transaksiController::class, 'update'])->name('detail_transaksi.update');
Route::delete('/detail_transaksi/hapus/{id}', [Detail_transaksiController::class, 'destroy'])->name('detail_transaksi.destroy');
