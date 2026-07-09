<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Lokasi;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard',[
            'barang' => Barang::count(),
            'kategori' => Kategori::count(),
            'supplier' => Supplier::count(),
            'lokasi' => Lokasi::count(),
            'barangMasuk' => BarangMasuk::count(),
            'barangKeluar' => BarangKeluar::count(),
        ]);
    }
}