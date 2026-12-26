<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PoliController extends Controller
{
    // ==============================
    // HALAMAN PENDAFTARAN POLI
    // ==============================

    public function get()
    {
        $user = Auth::user();

        $polis = Poli::all();

        $jadwals = JadwalPeriksa::with('dokter.poli')
            ->whereHas('dokter')
            ->orderBy('jam_mulai')
            ->get();

        return view('pasien.daftar', compact(
            'user',
            'polis',
            'jadwals'
        ));
    }


    // ==============================
    // PROSES PENDAFTARAN POLI
    // ==============================

    public function submit(Request $request)
    {
        $hariIni = now('Asia/Jakarta')->toDateString();

        // Validasi input
        $data = $request->validate([
            'id_poli' => 'required|integer|exists:poli,id',
            'id_jadwal' => 'required|integer|exists:jadwal_periksa,id',
            'tanggal_periksa' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . $hariIni,
            ],
            'keluhan' => 'required|string|max:1000',
        ], [
            'id_poli.required' =>
                'Silakan pilih poli.',

            'id_jadwal.required' =>
                'Silakan pilih jadwal dokter.',

            'tanggal_periksa.required' =>
                'Tanggal pemeriksaan wajib diisi.',

            'tanggal_periksa.after_or_equal' =>
                'Tanggal pemeriksaan tidak boleh sebelum hari ini.',

            'keluhan.required' =>
                'Keluhan wajib diisi.',
        ]);

        // Mengambil ID pasien dari akun login
        $pasienId = Auth::id();

        // Menyimpan pendaftaran dalam transaksi
        $pendaftaran = DB::transaction(function () use (
            $data,
            $pasienId
        ) {

            // Mengunci jadwal agar antrian tidak bertabrakan
            $jadwal = JadwalPeriksa::with('dokter')
                ->where('id', $data['id_jadwal'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan jadwal sesuai dengan poli
            if (
                !$jadwal->dokter ||
                (int) $jadwal->dokter->id_poli !== (int) $data['id_poli']
            ) {
                throw ValidationException::withMessages([
                    'id_jadwal' =>
                        'Jadwal dokter tidak sesuai dengan poli yang dipilih.',
                ]);
            }

            // Mengambil nama hari dalam bahasa Indonesia
            $tanggal = Carbon::parse(
                $data['tanggal_periksa'],
                'Asia/Jakarta'
            );

            $namaHari = $tanggal->locale('id')
                ->translatedFormat('l');

            // Memastikan tanggal sesuai hari praktik dokter
            if (
                strtolower(trim($jadwal->hari)) !==
                strtolower($namaHari)
            ) {
                throw ValidationException::withMessages([
                    'tanggal_periksa' =>
                        'Dokter hanya praktik pada hari ' .
                        $jadwal->hari . ' untuk jadwal ini.',
                ]);
            }

            // Mencegah pendaftaran setelah jam praktik selesai
            $jamSelesai = Carbon::parse(
                $data['tanggal_periksa'] . ' ' . $jadwal->jam_selesai,
                'Asia/Jakarta'
            );

            if (now('Asia/Jakarta')->greaterThanOrEqualTo($jamSelesai)) {
                throw ValidationException::withMessages([
                    'tanggal_periksa' =>
                        'Jam praktik dokter sudah selesai. Pilih tanggal lain.',
                ]);
            }

            // Mencegah pasien mendaftar dua kali
            // pada jadwal dan tanggal yang sama
            $sudahTerdaftar = DaftarPoli::where(
                'id_pasien',
                $pasienId
            )
                ->where('id_jadwal', $jadwal->id)
                ->where('tanggal_periksa', $data['tanggal_periksa'])
                ->exists();

            if ($sudahTerdaftar) {
                throw ValidationException::withMessages([
                    'id_jadwal' =>
                        'Anda sudah terdaftar pada jadwal dan tanggal tersebut.',
                ]);
            }

            // Mengambil nomor antrian terakhir
            // berdasarkan jadwal dan tanggal kunjungan
            $nomorTerakhir = DaftarPoli::where(
                'id_jadwal',
                $jadwal->id
            )
                ->where('tanggal_periksa', $data['tanggal_periksa'])
                ->max('no_antrian');

            // Nomor otomatis kembali ke 1 pada tanggal baru
            $nomorAntrian = ($nomorTerakhir ?? 0) + 1;

            // Menyimpan pendaftaran pasien
            return DaftarPoli::create([
                'id_pasien' => $pasienId,
                'id_jadwal' => $jadwal->id,
                'keluhan' => $data['keluhan'],
                'no_antrian' => $nomorAntrian,
                'tanggal_periksa' => $data['tanggal_periksa'],
                'status_antrian' => 'menunggu',
            ]);

        }, 3);

        // Format nomor antrian menjadi 001, 002, 003
        $nomor = str_pad(
            $pendaftaran->no_antrian,
            3,
            '0',
            STR_PAD_LEFT
        );

        return redirect()
            ->route('pasien.dashboard')
            ->with(
                'message',
                'Pendaftaran berhasil! Nomor antrian Anda ' . $nomor
            )
            ->with('type', 'success');
    }
}