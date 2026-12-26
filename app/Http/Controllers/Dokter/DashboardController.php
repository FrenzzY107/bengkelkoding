<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // ==============================
        // DATA DOKTER LOGIN
        // ==============================

        $dokter = Auth::user();

        $dokter->load('poli');

        // Tanggal hari ini berdasarkan WIB
        $hariIni = now('Asia/Jakarta')->toDateString();


        // ==============================
        // DATA PENDAFTARAN PASIEN
        // ==============================

        $pendaftaran = DaftarPoli::whereHas(
            'jadwalPeriksa',
            function ($query) use ($dokter) {
                $query->where('id_dokter', $dokter->id);
            }
        );


        // ==============================
        // STATISTIK PENDAFTARAN
        // ==============================

        // Total seluruh pendaftaran
        $totalPasien = (clone $pendaftaran)->count();

        // Total pendaftaran yang belum selesai
        $pasienMenunggu = (clone $pendaftaran)
            ->doesntHave('periksas')
            ->count();

        // Total pemeriksaan yang sudah selesai
        $pasienSelesai = (clone $pendaftaran)
            ->has('periksas')
            ->count();


        // ==============================
        // JADWAL PRAKTIK DOKTER
        // ==============================

        $jadwals = JadwalPeriksa::where(
            'id_dokter',
            $dokter->id
        )
            ->orderBy('jam_mulai')
            ->get();

        $totalJadwal = $jadwals->count();


        // ==============================
        // ANTRIAN PASIEN HARI INI
        // ==============================

        $antrianPasien = DaftarPoli::antrianDokterHariIni(
            $dokter->id
        )
            ->with([
                'pasien',
                'jadwalPeriksa'
            ])
            ->orderBy('id_jadwal')
            ->orderBy('no_antrian')
            ->get();


        // ==============================
        // ANTRIAN YANG SEDANG AKTIF
        // ==============================

        $antrianSekarang = $antrianPasien
            ->first(function ($antrian) {

                return in_array(
                    $antrian->status_antrian,
                    [
                        'dipanggil',
                        'diperiksa'
                    ],
                    true
                );

            });


        // ==============================
        // STATISTIK ANTRIAN HARI INI
        // ==============================

        // Total seluruh pendaftaran untuk hari ini
        $totalPasienHariIni = (clone $pendaftaran)
            ->where('tanggal_periksa', $hariIni)
            ->count();

        // Pasien yang masih menunggu
        $menungguHariIni = $antrianPasien
            ->where('status_antrian', 'menunggu')
            ->count();

        // Pasien yang sedang dipanggil
        $dipanggilHariIni = $antrianPasien
            ->where('status_antrian', 'dipanggil')
            ->count();

        // Pasien yang sedang diperiksa
        $diperiksaHariIni = $antrianPasien
            ->where('status_antrian', 'diperiksa')
            ->count();

        // Pemeriksaan selesai untuk jadwal hari ini
        $selesaiHariIni = (clone $pendaftaran)
            ->where('tanggal_periksa', $hariIni)
            ->has('periksas')
            ->count();


        // ==============================
        // PENDAFTARAN MENDATANG
        // ==============================

        $pasienMendatang = (clone $pendaftaran)
            ->with([
                'pasien',
                'jadwalPeriksa'
            ])
            ->where('tanggal_periksa', '>', $hariIni)
            ->doesntHave('periksas')
            ->orderBy('tanggal_periksa')
            ->orderBy('id_jadwal')
            ->orderBy('no_antrian')
            ->get();


        // ==============================
        // GRAFIK PERSENTASE PEMERIKSAAN
        // ==============================

        $persentaseSelesai = $totalPasien > 0
            ? round(($pasienSelesai / $totalPasien) * 100)
            : 0;


        // ==============================
        // KIRIM DATA KE DASHBOARD DOKTER
        // ==============================

        return view('dokter.dashboard', compact(
            'dokter',
            'hariIni',
            'totalPasien',
            'pasienMenunggu',
            'pasienSelesai',
            'totalJadwal',
            'jadwals',
            'antrianPasien',
            'antrianSekarang',
            'totalPasienHariIni',
            'menungguHariIni',
            'dipanggilHariIni',
            'diperiksaHariIni',
            'selesaiHariIni',
            'pasienMendatang',
            'persentaseSelesai'
        ));
    }
}