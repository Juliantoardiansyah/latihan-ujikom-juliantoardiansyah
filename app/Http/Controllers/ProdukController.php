<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::all();
        return view('home.produk.index', compact('produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|max:45',
            'nama_produk' => 'required',
            'ukuran' => 'required',
            'warna' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'diskon' => 'required',
        ]);

        Produk::create([
            'id_produk' => $request->id_produk, // ← ini tadinya salah: $required->name
            'nama_produk' => $request->nama_produk,
            'ukuran' => $request->ukuran,
            'warna' => $request->warna,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'diskon' => $request->diskon,
        ]);

        return redirect()->route('produk.index')->with('success', 'Data berhasil disimpan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('home.produk.edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
      
        $produk = Produk::findOrFail($id);

        $produk->update([
              'id_produk' => $request->id_produk,
            'nama_produk' => $request->nama_produk,
            'ukuran' => $request->ukuran,
            'warna' => $request->warna,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'diskon' => $request->diskon,
        ]);

        return redirect()->route('produk.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Data berhasil dihapus');
    }
}
