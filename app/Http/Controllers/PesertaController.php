<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;
use App\Models\Siswa;
use App\Models\Ujian;

class PesertaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Peserta::with(['siswa', 'ujian.matpel'])->get();
        return view('peserta.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = Siswa::all();
        $ujian = Ujian::all();
        return view('peserta.create', compact('siswa', 'ujian'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_ujian' => 'required',
            'nis' => 'required',
            'nilai' => 'required|integer|min:0|max:100'
        ]);

        $status = $request->nilai >= 75
            ? 'LULUS'
            : 'TIDAK LULUS';

        Peserta::create([
            'id_ujian' => $request->id_ujian,
            'nis' => $request->nis,
            'nilai' => $request->nilai,
            'status' => $status
        ]);

        return redirect('/peserta')
            ->with('success', 'Peserta Ujian berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Peserta::with(['siswa', 'ujian.matpel'])->findOrFail($id);
        return view('peserta.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Peserta::findOrFail($id);
        $siswa = Siswa::all();
        $ujian = Ujian::all();
        return view('peserta.edit', compact('data', 'siswa', 'ujian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Peserta::findOrFail($id);

        $request->validate([
            'id_ujian' => 'required',
            'nis' => 'required',
            'nilai' => 'required|integer|min:0|max:100'
        ]);

        $status = $request->nilai >= 75
            ? 'LULUS'
            : 'TIDAK LULUS';

        $data->update([
            'id_ujian' => $request->id_ujian,
            'nis' => $request->nis,
            'nilai' => $request->nilai,
            'status' => $status
        ]);

        return redirect('/peserta')
            ->with('success', 'Peserta Ujian berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Peserta::destroy($id);
        return redirect('/peserta')
            ->with('success', 'Peserta Ujian berhasil dihapus.');
    }
}
