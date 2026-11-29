<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $timestamps = false;

    protected $fillable = [
        'id_ruang',
        'nama_barang',
        'jumlah_barang',
        'kondisi_barang',
        'keterangan_barang',
        'kode_barang',
    ];

    public function ruang()
    {
        return $this->belongsTo(Ruang::class, 'id_ruang', 'id_ruang');
    }

    public function getKodeInventarisAttribute(): string
    {
        return 'INV-LAB-' . str_pad((string) $this->id_barang, 3, '0', STR_PAD_LEFT);
    }
}