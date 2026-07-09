<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangMasuk = BarangMasuk::with(['barang','user'])
                    ->latest()
                    ->get();

          return view('barang_masuk.index', compact('barangMasuk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang_masuk.create', [
        'barang' => Barang::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
        {
            $request->validate([
            'barang_id' => 'required',
            'tanggal_masuk' => 'required',
            'jumlah' => 'required|numeric|min:1'
        ]);

        BarangMasuk::create([
            'barang_id' => $request->barang_id,
            'user_id' => auth()->id(),
            'tanggal_masuk' => $request->tanggal_masuk,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        $barang = Barang::find($request->barang_id);

        $barang->stok += $request->jumlah;

        $barang->save();

        return redirect()
            ->route('barang_masuk.index')
            ->with('success','Barang berhasil masuk');
    }

    /**
     * Display the specified resource.
     */
    public function show(BarangMasuk $barangMasuk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BarangMasuk $barangMasuk)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BarangMasuk $barangMasuk)
    {
        //
    }
}
