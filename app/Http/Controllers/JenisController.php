<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Jenis::all();

        return view('admin.jenis.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.jenis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_jenis' => 'required',
            'nama_jenis' => 'required',
            'harga_sewa' => 'required|numeric',
            'status' => 'required|in:tersedia,tidak_tersedia',
        ]);

        Jenis::create($request->all());

        return redirect()->route('jenis.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jenis $jenis)
    {
        return view('admin.jenis.show', compact('jenis'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jenis $jenis)
    {
        return view('admin.jenis.edit', compact('jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jenis $jenis)
    {
        $request->validate([
            'id_jenis' => 'required',
            'nama_jenis' => 'required',
            'harga_sewa' => 'required|numeric',
            'status' => 'required|in:tersedia,tidak_tersedia',
        ]);

        $jenis->update($request->all());

        return redirect()->route('jenis.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jenis $jenis)
    {
        $jenis->delete();

        return redirect()->route('jenis.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
