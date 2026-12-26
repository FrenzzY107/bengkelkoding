<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{
    // ==============================
    // PANGGIL DAN PANGGIL ULANG
    // ==============================

    public function panggil($id)
    {
        return DB::transaction(function () use ($id) {

            $dokterId = Auth::id();

            // Mencegah dua proses pemanggilan bersamaan
            User::whereKey($dokterId)
                ->lockForUpdate()
                ->firstOrFail();

            $query = DaftarPoli::antrianDokterHariIni(
                $dokterId
            );

            $antrian = (clone $query)
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Cek pasien yang sedang diperiksa
            if ($antrian->isDiperiksa()) {

                return back()->with(
                    'antrian_error',
                    'Pasien sedang diperiksa.'
                );
            }

            // Cek panggilan dokter yang masih aktif
            $adaAntrianAktif = (clone $query)
                ->where('id', '!=', $antrian->id)
                ->whereIn('status_antrian', [
                    'dipanggil',
                    'diperiksa'
                ])
                ->exists();

            if ($adaAntrianAktif) {

                return back()->with(
                    'antrian_error',
                    'Selesaikan pemeriksaan pasien sebelumnya terlebih dahulu.'
                );
            }

            // Memastikan urutan nomor antrian
            $adaNomorSebelumnya = (clone $query)
                ->where('id_jadwal', $antrian->id_jadwal)
                ->where('status_antrian', 'menunggu')
                ->where('no_antrian', '<', $antrian->no_antrian)
                ->exists();

            if ($adaNomorSebelumnya) {

                return back()->with(
                    'antrian_error',
                    'Panggil nomor antrian sebelumnya terlebih dahulu.'
                );
            }

            // Mengubah status menjadi dipanggil
            $antrian->update([
                'status_antrian' => 'dipanggil',
                'waktu_panggil' => now('Asia/Jakarta'),
            ]);

            $nomor = str_pad(
                $antrian->no_antrian,
                3,
                '0',
                STR_PAD_LEFT
            );

            return redirect()
                ->route('dokter.dashboard')
                ->with(
                    'antrian_sukses',
                    'Nomor antrian ' . $nomor . ' berhasil dipanggil.'
                );

        }, 3);
    }


    // ==============================
    // MULAI PEMERIKSAAN
    // ==============================

    public function mulai($id)
    {
        return DB::transaction(function () use ($id) {

            $dokterId = Auth::id();

            User::whereKey($dokterId)
                ->lockForUpdate()
                ->firstOrFail();

            $antrian = DaftarPoli::antrianDokterHariIni(
                $dokterId
            )
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$antrian->isDipanggil()) {

                return back()->with(
                    'antrian_error',
                    'Pasien harus dipanggil terlebih dahulu.'
                );
            }

            // Mengubah status pemeriksaan
            $antrian->update([
                'status_antrian' => 'diperiksa',
                'waktu_mulai' => now('Asia/Jakarta'),
            ]);

            return redirect()->route(
                'periksa-pasien.create',
                $antrian->id
            );

        }, 3);
    }
}