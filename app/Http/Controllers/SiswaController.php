<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Siswa::all();
        $totalSiswa = Siswa::count();
        $totalMatpel = \App\Models\MataPelajaran::count();
        $totalUjian = \App\Models\Ujian::count();
        $totalPeserta = \App\Models\Peserta::count();

        return view('siswa.index', compact('data', 'totalSiswa', 'totalMatpel', 'totalUjian', 'totalPeserta'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama' => 'required',
            'alamat' => 'required'
        ]);

        Siswa::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'alamat' => $request->alamat
        ]);

        return redirect('/siswa')
                ->with('success', 'Data berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Siswa::findOrFail($id);

        return view('siswa.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Siswa::findOrFail($id);

        return view('siswa.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Siswa::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'alamat' => 'required'
        ]);

        $data->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat
        ]);

        return redirect('/siswa')
                ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Siswa::destroy($id);

        return redirect('/siswa')
                ->with('success', 'Data berhasil dihapus');
    }
}