<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi; // PERBAIKAN: Menggunakan nama model yang benar (PascalCase)
use App\Models\Transaksi; // Diperlukan untuk form
use App\Models\Produk;     // Diperlukan untuk form
use Illuminate\Http\Request;

class DetailTransaksiController extends Controller // PERBAIKAN: Menggunakan nama controller yang benar
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detail_transaksi = DetailTransaksi::all();
        return view('home.detail_transaksi.index', compact('detail_transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $transaksis = Transaksi::all();
        $produks = Produk::all();
        return view('home.detail_transaksi.create', compact('transaksis', 'produks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'transaksi_id' => 'required|numeric', // PERBAIKAN: Menggunakan kolom transaksi_id
            'produk_id' => 'required|numeric',   // PERBAIKAN: Menggunakan kolom produk_id
            'jumlah' => 'required|integer',
            'subtotal' => 'required|numeric',
        ]);

        DetailTransaksi::create([
            'transaksi_id' => $request->transaksi_id,
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'subtotal' => $request->subtotal,
        ]);

        return redirect()->route('detail_transaksi.index')->with('success', 'Data berhasil disimpan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $detail_transaksi = DetailTransaksi::findOrFail($id);
        $transaksis = Transaksi::all();
        $produks = Produk::all();
        return view('home.detail_transaksi.edit', compact('detail_transaksi', 'transaksis', 'produks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'transaksi_id' => 'required|numeric',
            'produk_id' => 'required|numeric',
            'jumlah' => 'required|integer',
            'subtotal' => 'required|numeric',
        ]);

        $detail_transaksi = DetailTransaksi::findOrFail($id);

        $detail_transaksi->update([
            'transaksi_id' => $request->transaksi_id,
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'subtotal' => $request->subtotal,
        ]);

        return redirect()->route('detail_transaksi.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $detail_transaksi = DetailTransaksi::findOrFail($id);
        $detail_transaksi->delete();

        return redirect()->route('detail_transaksi.index')->with('success', 'Data berhasil dihapus');
    }
}
