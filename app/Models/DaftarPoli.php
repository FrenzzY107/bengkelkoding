<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarPoli extends Model
{
    protected $table = 'daftar_poli';

    protected $fillable = [
        'id_pasien',
        'id_jadwal',
        'keluhan',
        'no_antrian',
        'tanggal_periksa',
        'status_antrian',
        'waktu_panggil',
        'waktu_mulai',
    ];

    protected $casts = [
        'tanggal_periksa' => 'date',
        'waktu_panggil' => 'datetime',
        'waktu_mulai' => 'datetime',
    ];


    // RELASI PASIEN
    public function pasien()
    {
        return $this->belongsTo(
            User::class,
            'id_pasien'
        );
    }


    // RELASI JADWAL
    public function jadwalPeriksa()
    {
        return $this->belongsTo(
            JadwalPeriksa::class,
            'id_jadwal'
        );
    }


    // RELASI PEMERIKSAAN
    public function periksas()
    {
        return $this->hasMany(
            Periksa::class,
            'id_daftar_poli'
        );
    }


    // ANTRIAN DOKTER HARI INI
    public function scopeAntrianDokterHariIni(
        $query,
        $dokterId
    ) {
        return $query
            ->where(
                'tanggal_periksa',
                now('Asia/Jakarta')->toDateString()
            )
            ->whereHas(
                'jadwalPeriksa',
                function ($query) use ($dokterId) {
                    $query->where('id_dokter', $dokterId);
                }
            )
            ->whereIn('status_antrian', [
                'menunggu',
                'dipanggil',
                'diperiksa'
            ])
            ->doesntHave('periksas');
    }


    // STATUS ANTRIAN
    public function isMenunggu(): bool
    {
        return $this->status_antrian === 'menunggu';
    }

    public function isDipanggil(): bool
    {
        return $this->status_antrian === 'dipanggil';
    }

    public function isDiperiksa(): bool
    {
        return $this->status_antrian === 'diperiksa';
    }

    public function isSelesai(): bool
    {
        return $this->status_antrian === 'selesai';
    }
}