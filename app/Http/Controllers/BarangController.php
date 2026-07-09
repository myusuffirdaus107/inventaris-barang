<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with(['kategori','supplier'])->latest()->get();

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create',[
            'kategori'=>Kategori::all(),
            'supplier'=>Supplier::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang'=>'required|unique:barang,kode_barang',
            'nama_barang'=>'required',
            'kategori_id'=>'required',
            'supplier_id'=>'required',
            'stok'=>'required|numeric',
            'harga'=>'required|numeric',
            'satuan'=>'required'
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
        ->with('success','Barang berhasil ditambahkan');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit',[
            'barang'=>$barang,
            'kategori'=>Kategori::all(),
            'supplier'=>Supplier::all()
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang'=>'required|unique:barang,kode_barang,'.$barang->id,
            'nama_barang'=>'required',
            'kategori_id'=>'required',
            'supplier_id'=>'required',
            'stok'=>'required|numeric',
            'harga'=>'required|numeric',
            'satuan'=>'required'
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')
        ->with('success','Barang berhasil diupdate');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
        ->with('success','Barang berhasil dihapus');
    }

        public function exportPdf()
    {
        $barang = Barang::with(['kategori', 'supplier'])->get();

        $pdf = Pdf::loadView('barang.pdf', compact('barang'));

        return $pdf->download('laporan_barang.pdf');
    }

        public function exportExcel()
    {
        $barang = Barang::with(['kategori', 'supplier'])->get();

        $filename = "laporan_barang.csv";

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($barang) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Kode Barang',
                'Nama Barang',
                'Kategori',
                'Supplier',
                'Stok',
                'Harga',
                'Satuan'
            ]);

            foreach ($barang as $item) {
                fputcsv($file, [
                    $item->kode_barang,
                    $item->nama_barang,
                    $item->kategori->nama_kategori,
                    $item->supplier->nama_supplier,
                    $item->stok,
                    $item->harga,
                    $item->satuan,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}