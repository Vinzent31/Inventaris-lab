<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    public $timestamps = false;

    protected $fillable = [
        'nama_peminjam',
        'nis',
        'kelas_jurusan',
        'id_barang',
        'jumlah_barang',
        'status_peminjaman',
        'waktu_peminjaman',
        'waktu_pengembalian',
        'hari_terlambat',
        'denda',
    ];

    protected $casts = [
        'waktu_peminjaman'   => 'datetime',
        'waktu_pengembalian' => 'datetime',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    /**
     * Hitung hari keterlambatan & total denda (Rp10.000/hari).
     * Batas pinjam default: 3 hari setelah waktu_peminjaman.
     */
    public function hitungDenda($waktuAcuan = null, int $batasHari = 3, int $tarifPerHari = 10000): array
    {
        if (empty($this->waktu_peminjaman)) {
            return ['hari' => 0, 'denda' => 0];
        }

        // Jika sudah dikembalikan dan denda sudah tercatat, pakai nilai tersimpan
        if (!is_null($this->waktu_pengembalian) && !is_null($this->denda)) {
            return [
                'hari'  => (int) ($this->hari_terlambat ?? 0),
                'denda' => (int) $this->denda,
            ];
        }

        $mulaiPinjam = Carbon::parse($this->waktu_peminjaman);
        $batasWaktu  = $mulaiPinjam->copy()->addDays($batasHari);
        $acuan       = $waktuAcuan
            ? Carbon::parse($waktuAcuan)
            : (!is_null($this->waktu_pengembalian) ? Carbon::parse($this->waktu_pengembalian) : now());

        if ($acuan->lte($batasWaktu)) {
            return ['hari' => 0, 'denda' => 0];
        }

        // Dihitung per hari keterlambatan melewati batas waktu
        $detikTerlambat = $batasWaktu->diffInSeconds($acuan);
        $hariTerlambat  = max(1, (int) ceil($detikTerlambat / 86400));
        $totalDenda     = $hariTerlambat * $tarifPerHari;

        return [
            'hari'  => $hariTerlambat,
            'denda' => $totalDenda,
        ];
    }
}