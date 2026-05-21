<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Ujian;
use App\Models\MataPelajaran;
use App\Models\Peserta;

class UjianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Ujian::with('matpel')->get();

        return view('ujian.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matpel = MataPelajaran::all();

        return view('ujian.create', compact('matpel'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Ujian::create([
            'nama_ujian' => $request->nama_ujian,
            'id_matpel' => $request->id_matpel,
            'tanggal' => $request->tanggal
        ]);

        return redirect('/ujian');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Ujian::findOrFail($id);

        return view('ujian.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Ujian::findOrFail($id);

        $matpel = MataPelajaran::all();

        return view('ujian.edit', compact('data', 'matpel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Ujian::findOrFail($id);

        $data->update([
            'nama_ujian' => $request->nama_ujian,
            'id_matpel' => $request->id_matpel,
            'tanggal' => $request->tanggal
        ]);

        return redirect('/ujian');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Ujian::destroy($id);

        return redirect('/ujian');
    }

    /**
     * LAPORAN
     */

    // A. Ujian berdasarkan tanggal
    public function laporanTanggal(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->toDateString());
        $data = Ujian::whereDate('tanggal', $tanggal)
                        ->with('matpel')
                        ->get();

        return view('laporan.ujian_tanggal', compact('data', 'tanggal'));
    }

    // B. Nama ujian + jumlah peserta
    public function laporanPeserta()
    {
        $data = Ujian::with('matpel')
            ->withCount('peserta')
            ->get();

        return view('laporan.jumlah_peserta', compact('data'));
    }

    // C. Jumlah siswa lulus dalam semua Ujian yang diikutinya
    public function laporanLulus()
    {
        $siswas = \App\Models\Siswa::whereHas('peserta')
            ->whereDoesntHave('peserta', function ($query) {
                $query->where('status', 'TIDAK LULUS');
            })
            ->get();

        $total = $siswas->count();

        return view('laporan.lulus', compact('total', 'siswas'));
    }

    // D. Siswa tidak lulus dan mata pelajaran apa
    public function laporanTidakLulus()
    {
        $data = Peserta::with(['siswa', 'ujian.matpel'])
            ->where('status', 'TIDAK LULUS')
            ->get();

        return view('laporan.tidak_lulus', compact('data'));
    }
}