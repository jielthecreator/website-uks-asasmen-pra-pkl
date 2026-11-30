<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kunjungan;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kunjungans = Kunjungan::all();
        return view('datakunjungan', compact('kunjungans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tambahkunjungan');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'obat_id' => 'required',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required',
            'jumlah_obat' => 'required|integer',
        ]);

        kunjungan::create($request->all());

        return redirect()->route('datakunjungan')
                        ->with('sukses','Kunjungan Berhasil Ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kunjungan = kunjungan::findOrFail($id);
        return view('detailkunjungan', compact('kunjungan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kunjungan = kunjungan::findOrFail($id);
        return view('editkunjungan', compact('kunjungan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'siswa_id' => 'required',
            'obat_id' => 'required',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required',
            'jumlah_obat' => 'required|integer',
        ]);

        $kunjungan = kunjungan::findOrFail($id);
        $kunjungan->update($request->all());

        return redirect()->route('datakunjungan')
                        ->with('sukses','Kunjungan Berhasil Diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kunjungan = kunjungan::findOrFail($id);
        $kunjungan->delete();

        return redirect()->route('datakunjungan')
                        ->with('sukses','Kunjungan Berhasil Dihapus.');
    }
}
