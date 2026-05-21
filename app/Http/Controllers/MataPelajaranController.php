<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataPelajaran;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = MataPelajaran::all();
        return view('matpel.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('matpel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_matpel' => 'required|max:50'
        ]);

        MataPelajaran::create([
            'nama_matpel' => $request->nama_matpel
        ]);

        return redirect('/matpel')
            ->with('success', 'Mata Pelajaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = MataPelajaran::findOrFail($id);
        return view('matpel.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = MataPelajaran::findOrFail($id);
        return view('matpel.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = MataPelajaran::findOrFail($id);

        $request->validate([
            'nama_matpel' => 'required|max:50'
        ]);

        $data->update([
            'nama_matpel' => $request->nama_matpel
        ]);

        return redirect('/matpel')
            ->with('success', 'Mata Pelajaran berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        MataPelajaran::destroy($id);
        return redirect('/matpel')
            ->with('success', 'Mata Pelajaran berhasil dihapus.');
    }
}
