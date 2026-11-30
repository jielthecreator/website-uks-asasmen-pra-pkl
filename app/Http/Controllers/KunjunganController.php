<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])->latest()->get();
        return view('datakunjungan', compact('kunjungans'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        $obats  = Obat::all();

        return view('tambahkunjungan', compact('siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id'          => 'required|exists:siswas,id',
            'obat_id'           => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        Kunjungan::create($validated);

        return redirect()->route('kunjungan.index')
            ->with('sukses', 'Data kunjungan berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $siswas    = Siswa::all();
        $obats     = Obat::all();

        // Jika form edit memakai file tambahkunjungan.blade.php, biarkan 'tambahkunjungan'.
        // Jika pakai file terpisah, ubah jadi 'editkunjungan'.
        return view('tambahkunjungan', compact('kunjungan', 'siswas', 'obats'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'siswa_id'          => 'required|exists:siswas,id',
            'obat_id'           => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        $kunjungan = Kunjungan::findOrFail($id);
        $kunjungan->update($validated);

        return redirect()->route('kunjungan.index')
            ->with('sukses', 'Data kunjungan berhasil diedit.');
    }

    public function destroy(string $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $kunjungan->delete();

        return redirect()->route('kunjungan.index')
            ->with('sukses', 'Data kunjungan berhasil dihapus.');
    }
}