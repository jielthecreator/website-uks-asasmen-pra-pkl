<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $obats = obat::all();
        return view('dataobat', compact('obats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tambahobat');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer',
            'satuan' => 'required',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        obat::create($request->all());

        return redirect()->route('dataobat')
                        ->with('sukses','Obat Berhasil Ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $obat = obat::findOrFail($id);
        return view('detailobat', compact('obat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $obat = obat::findOrFail($id);
        return view('editobat', compact('obat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_obat' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer',
            'satuan' => 'required',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        $obat = obat::findOrFail($id);
        $obat->update($request->all());

        return redirect()->route('dataobat')
                        ->with('sukses','Obat Berhasil Diedit.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $obat = obat::findOrFail($id);
        $obat->delete();

        return redirect()->route('dataobat')
                        ->with('sukses','Obat Berhasil Dihapus.');
    }
}
