<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\Periksa;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ==============================
        // DATA PASIEN LOGIN
        // ==============================

        $pasien = Auth::user();

        $hariIni = Carbon::now('Asia/Jakarta')
            ->toDateString();


        // ==============================
        // DATA PENDAFTARAN PASIEN
        // ==============================

        $pendaftaran = DaftarPoli::where(
            'id_pasien',
            $pasien->id
        );


        // ==============================
        // STATISTIK KESELURUHAN
        // ==============================

        // Total seluruh pendaftaran
        $totalPendaftaran = (clone $pendaftaran)
            ->count();

        // Total pemeriksaan belum selesai
        $totalMenunggu = (clone $pendaftaran)
            ->doesntHave('periksas')
            ->count();

        // Total pemeriksaan selesai
        $totalSelesai = (clone $pendaftaran)
            ->has('periksas')
            ->count();

        // Total biaya pemeriksaan
        $totalBiaya = Periksa::whereHas(
            'daftarPoli',
            function ($query) use ($pasien) {
                $query->where(
                    'id_pasien',
                    $pasien->id
                );
            }
        )->sum('biaya_periksa');


        // ==============================
        // SELURUH ANTRIAN BELUM SELESAI
        // ==============================

        $antrianAktif = (clone $pendaftaran)
            ->with([
                'jadwalPeriksa.dokter.poli'
            ])
            ->doesntHave('periksas')
            ->orderByRaw(
                'CASE
                    WHEN tanggal_periksa = ? THEN 0
                    WHEN tanggal_periksa > ? THEN 1
                    WHEN tanggal_periksa IS NULL THEN 3
                    ELSE 2
                END',
                [$hariIni, $hariIni]
            )
            ->orderBy('tanggal_periksa')
            ->orderBy('no_antrian')
            ->get();


        // ==============================
        // ANTRIAN HARI INI
        // ==============================

        $antrianHariIni = $antrianAktif
            ->filter(function ($antrian) use ($hariIni) {

                if (!$antrian->tanggal_periksa) {
                    return false;
                }

                return Carbon::parse(
                    $antrian->tanggal_periksa
                )->toDateString() === $hariIni;

            })
            ->whereIn('status_antrian', [
                'menunggu',
                'dipanggil',
                'diperiksa',
            ])
            ->values();


        // ==============================
        // JADWAL PEMERIKSAAN MENDATANG
        // ==============================

        $antrianMendatang = $antrianAktif
            ->filter(function ($antrian) use ($hariIni) {

                if (!$antrian->tanggal_periksa) {
                    return false;
                }

                return Carbon::parse(
                    $antrian->tanggal_periksa
                )->toDateString() > $hariIni;

            })
            ->sortBy('tanggal_periksa')
            ->values();


        // ==============================
        // STATUS ANTRIAN PASIEN
        // ==============================

        // Pasien sedang menunggu
        $antrianMenunggu = $antrianHariIni
            ->where('status_antrian', 'menunggu')
            ->values();

        // Pasien sedang dipanggil dokter
        $antrianDipanggil = $antrianHariIni
            ->where('status_antrian', 'dipanggil')
            ->sortByDesc('waktu_panggil')
            ->first();

        // Pasien sedang dalam pemeriksaan
        $antrianDiperiksa = $antrianHariIni
            ->where('status_antrian', 'diperiksa')
            ->sortByDesc('waktu_mulai')
            ->first();


        // ==============================
        // STATISTIK PEMERIKSAAN HARI INI
        // ==============================

        $totalAntrianHariIni = $antrianHariIni
            ->count();

        $totalMenungguHariIni = $antrianHariIni
            ->where('status_antrian', 'menunggu')
            ->count();

        $totalDipanggilHariIni = $antrianHariIni
            ->where('status_antrian', 'dipanggil')
            ->count();

        $totalDiperiksaHariIni = $antrianHariIni
            ->where('status_antrian', 'diperiksa')
            ->count();

        $totalSelesaiHariIni = (clone $pendaftaran)
            ->whereDate('tanggal_periksa', $hariIni)
            ->has('periksas')
            ->count();

        $totalJadwalMendatang = $antrianMendatang
            ->count();


        // ==============================
        // INFORMASI POSISI ANTRIAN
        // ==============================

        // Mengambil ID jadwal milik pasien hari ini
        $idJadwalHariIni = $antrianHariIni
            ->pluck('id_jadwal')
            ->unique()
            ->values();

        // Hanya mengambil nomor dan status antrean
        // Identitas pasien lain tidak ditampilkan
        $daftarAntrianHariIni = $idJadwalHariIni->isNotEmpty()
            ? DaftarPoli::query()
                ->select([
                    'id_jadwal',
                    'no_antrian',
                    'status_antrian',
                ])
                ->whereIn('id_jadwal', $idJadwalHariIni)
                ->whereDate('tanggal_periksa', $hariIni)
                ->whereIn('status_antrian', [
                    'menunggu',
                    'dipanggil',
                    'diperiksa',
                ])
                ->doesntHave('periksas')
                ->orderBy('no_antrian')
                ->get()
                ->groupBy('id_jadwal')
            : collect();


        // Menghitung posisi setiap antrean pasien
        foreach ($antrianHariIni as $antrian) {

            $antrianJadwal = $daftarAntrianHariIni
                ->get($antrian->id_jadwal, collect());

            // Jumlah pasien yang masih menunggu di depan
            $antrian->sisa_antrian = $antrianJadwal
                ->where('status_antrian', 'menunggu')
                ->where('no_antrian', '<', $antrian->no_antrian)
                ->count();

            // Nomor antrean yang sedang dilayani
            $sedangDilayani = $antrianJadwal
                ->whereIn('status_antrian', [
                    'dipanggil',
                    'diperiksa',
                ])
                ->first();

            $antrian->nomor_sekarang =
                $sedangDilayani?->no_antrian;

            // Total pasien yang belum selesai dalam jadwal sama
            $antrian->total_antrian = $antrianJadwal
                ->count();
        }


        // ==============================
        // NOTIFIKASI PEMANGGILAN
        // ==============================

        $notifikasiAntrian = null;

        if ($antrianDipanggil) {

            $notifikasiAntrian = [
                'status' => 'dipanggil',

                'judul' => 'Nomor Antrean Anda Dipanggil!',

                'pesan' => 'Silakan segera menuju ruang pemeriksaan.',

                'nomor' => str_pad(
                    $antrianDipanggil->no_antrian,
                    3,
                    '0',
                    STR_PAD_LEFT
                ),

                'dokter' => $antrianDipanggil
                    ->jadwalPeriksa?->dokter?->nama ?? '-',

                'poli' => $antrianDipanggil
                    ->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-',

                'waktu' => $antrianDipanggil->waktu_panggil
                    ? Carbon::parse(
                        $antrianDipanggil->waktu_panggil
                    )->format('H:i:s')
                    : null,

                'id' => $antrianDipanggil->id,
            ];

        } elseif ($antrianDiperiksa) {

            $notifikasiAntrian = [
                'status' => 'diperiksa',

                'judul' => 'Pemeriksaan Sedang Berlangsung',

                'pesan' => 'Anda sedang menjalani pemeriksaan dokter.',

                'nomor' => str_pad(
                    $antrianDiperiksa->no_antrian,
                    3,
                    '0',
                    STR_PAD_LEFT
                ),

                'dokter' => $antrianDiperiksa
                    ->jadwalPeriksa?->dokter?->nama ?? '-',

                'poli' => $antrianDiperiksa
                    ->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-',

                'waktu' => $antrianDiperiksa->waktu_mulai
                    ? Carbon::parse(
                        $antrianDiperiksa->waktu_mulai
                    )->format('H:i:s')
                    : null,

                'id' => $antrianDiperiksa->id,
            ];
        }


        // ==============================
        // RIWAYAT PEMERIKSAAN TERAKHIR
        // ==============================

        $riwayatTerakhir = Periksa::with([
            'daftarPoli.jadwalPeriksa.dokter.poli'
        ])
            ->whereHas(
                'daftarPoli',
                function ($query) use ($pasien) {

                    $query->where(
                        'id_pasien',
                        $pasien->id
                    );

                }
            )
            ->orderByDesc('tgl_periksa')
            ->orderByDesc('id')
            ->limit(5)
            ->get();


        // ==============================
        // PERSENTASE PEMERIKSAAN
        // ==============================

        $persentaseSelesai = $totalPendaftaran > 0
            ? round(
                ($totalSelesai / $totalPendaftaran) * 100
            )
            : 0;


        // ==============================
        // KIRIM DATA KE DASHBOARD PASIEN
        // ==============================

        return view('pasien.dashboard', compact(
            'pasien',
            'hariIni',

            // Statistik keseluruhan
            'totalPendaftaran',
            'totalMenunggu',
            'totalSelesai',
            'totalBiaya',
            'persentaseSelesai',

            // Informasi antrean
            'antrianAktif',
            'antrianHariIni',
            'antrianMendatang',
            'antrianMenunggu',
            'antrianDipanggil',
            'antrianDiperiksa',

            // Statistik hari ini
            'totalAntrianHariIni',
            'totalMenungguHariIni',
            'totalDipanggilHariIni',
            'totalDiperiksaHariIni',
            'totalSelesaiHariIni',
            'totalJadwalMendatang',

            // Notifikasi
            'notifikasiAntrian',

            // Riwayat pemeriksaan
            'riwayatTerakhir'
        ));
    }
}