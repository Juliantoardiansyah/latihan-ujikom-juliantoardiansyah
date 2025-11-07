<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::all();
        return view('home.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        return view('home.transaksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|max:45',
            'tanggal' => 'required|date',
            'total_harga' => 'required|numeric',
            'metode_pembayaran' => 'required|max:100',
        ]);

        Transaksi::create($request->all());
        return redirect()->route('transaksi.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('home.transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_transaksi' => 'required|max:45',
            'tanggal' => 'required|date',
            'total_harga' => 'required|numeric',
            'metode_pembayaran' => 'required|max:100',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update($request->all());

        return redirect()->route('transaksi.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Data berhasil dihapus');
    }
}
