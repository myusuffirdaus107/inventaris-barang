<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barangKeluar = BarangKeluar::with(['barang','user'])
                        ->latest()
                        ->get();

        return view('barang_keluar.index', compact('barangKeluar'));
    }

    public function create()
    {
        return view('barang_keluar.create',[
            'barang' => Barang::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'tanggal_keluar' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tujuan' => 'required'
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Cek stok
        if ($barang->stok < $request->jumlah) {
            return back()->withErrors([
                'jumlah' => 'Stok barang tidak mencukupi.'
            ])->withInput();
        }

        BarangKeluar::create([
            'barang_id' => $request->barang_id,
            'user_id' => auth()->id(),
            'tanggal_keluar' => $request->tanggal_keluar,
            'jumlah' => $request->jumlah,
            'tujuan' => $request->tujuan,
            'keterangan' => $request->keterangan,
        ]);

        // Kurangi stok
        $barang->stok -= $request->jumlah;
        $barang->save();

        return redirect()
            ->route('barang_keluar.index')
            ->with('success','Barang berhasil keluar');
    }

    public function show(BarangKeluar $barangKeluar)
    {
        //
    }

    public function edit(BarangKeluar $barangKeluar)
    {
        //
    }

    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        //
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        //
    }
}