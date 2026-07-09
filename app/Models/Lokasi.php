<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasi';

    protected $fillable = [
        'kode_lokasi',
        'nama_lokasi',
        'keterangan',
    ];

    public function barang()
    {
        return $this->belongsToMany(
            Barang::class,
            'barang_lokasi'
        )->withPivot('stok')->withTimestamps();
    }
}
