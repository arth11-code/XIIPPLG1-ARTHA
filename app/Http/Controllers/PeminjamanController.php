<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use App\Models\Pelanggan;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Peminjaman::with(['pelanggan', 'jenis'])->get();

        return view('peminjaman.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggan = Pelanggan::all();
        $jenis = Jenis::all();

        return view('peminjaman.create', compact('pelanggan', 'jenis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_peminjaman' => 'required',
            'pelanggan_id' => 'required',
            'jenis_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $jenis = Jenis::findOrFail($request->jenis_id);

        // Hitung jumlah hari (termasuk hari pertama)
        $tanggalPinjam = Carbon::parse($request->tanggal_pinjam);
        $tanggalKembali = Carbon::parse($request->tanggal_kembali);
        $hari = $tanggalPinjam->diffInDays($tanggalKembali) + 1;

        // Hitung total bayar
        $total = $hari * $jenis->harga_sewa;

        Peminjaman::create([
            'id_peminjaman' => $request->id_peminjaman,
            'pelanggan_id' => $request->pelanggan_id,
            'jenis_id' => $request->jenis_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'total_bayar' => $total,
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjaman $peminjaman)
    {
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peminjaman $peminjaman)
    {
        $pelanggan = Pelanggan::all();
        $jenis = Jenis::all();

        return view('peminjaman.edit', compact('peminjaman', 'pelanggan', 'jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'id_peminjaman' => 'required',
            'pelanggan_id' => 'required',
            'jenis_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $jenis = Jenis::findOrFail($request->jenis_id);

        $tanggalPinjam = Carbon::parse($request->tanggal_pinjam);
        $tanggalKembali = Carbon::parse($request->tanggal_kembali);
        $hari = $tanggalPinjam->diffInDays($tanggalKembali) + 1;

        $total = $hari * $jenis->harga_sewa;

        $peminjaman->update([
            'id_peminjaman' => $request->id_peminjaman,
            'pelanggan_id' => $request->pelanggan_id,
            'jenis_id' => $request->jenis_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'total_bayar' => $total,
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status == 'disewa') {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Tidak bisa menghapus peminjaman yang sedang disewa');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus');
    }

    /**
     * Mark peminjaman as dikembalikan.
     */
    public function kembalikan(Peminjaman $peminjaman)
    {
        $peminjaman->update(['status' => 'dikembalikan']);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dikembalikan');
    }
}
