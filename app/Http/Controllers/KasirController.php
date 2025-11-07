<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kasir = Kasir::all();
        return view('home.kasir.index', compact('kasir'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.kasir.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:45',
            'username' => 'required',
            'password' => 'required',
        ]);

        Kasir::create([
            'name' => $request->name, // ← ini tadinya salah: $required->name
            'username' => $request->username,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('kasir.index')->with('success', 'Data berhasil disimpan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kasir = Kasir::findOrFail($id);
        return view('home.kasir.edit', compact('kasir'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:45',
            'username' => 'required',
        ]);

        $kasir = Kasir::findOrFail($id);

        $kasir->update([
            'name' => $request->name,
            'username' => $request->username,
            // password hanya diupdate jika diisi
            'password' => $request->password ? bcrypt($request->password) : $kasir->password,
        ]);

        return redirect()->route('kasir.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kasir = Kasir::findOrFail($id);
        $kasir->delete();

        return redirect()->route('kasir.index')->with('success', 'Data berhasil dihapus');
    }
}
