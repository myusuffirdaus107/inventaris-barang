<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BarangLokasi extends Model
{
     use HasFactory;

    protected $table = 'barang_lokasi';

    protected $fillable = [
        'barang_id',
        'lokasi_id',
        'stok',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }
}
