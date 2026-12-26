<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    // Biaya tetap jasa pemeriksaan dokter
    private const BIAYA_JASA = 150000;


    // ==============================
    // DATA PASIEN MILIK DOKTER LOGIN
    // ==============================

    private function pasienDokter(): Builder
    {
        return DaftarPoli::query()
            ->whereHas('jadwalPeriksa', function ($query) {

                $query->where(
                    'id_dokter',
                    Auth::id()
                );

            });
    }


    // ==============================
    // VALIDASI STATUS PEMERIKSAAN
    // ==============================

    private function cekPemeriksaan(
        DaftarPoli $daftarPoli,
        string $hariIni
    ): ?string {

        // Mencegah pemeriksaan ganda
        if (
            $daftarPoli->status_antrian === 'selesai'
            || $daftarPoli->periksas()->exists()
        ) {
            return 'Pasien sudah selesai diperiksa.';
        }


        // Memeriksa ketersediaan tanggal
        if (!$daftarPoli->tanggal_periksa) {

            return 'Tanggal pemeriksaan pasien belum tercatat.';

        }


        // Memastikan jadwal pemeriksaan hari ini
        if (
            $daftarPoli->getRawOriginal('tanggal_periksa')
            !== $hariIni
        ) {

            return 'Pasien hanya dapat diperiksa pada tanggal yang dijadwalkan.';

        }


        // Pasien belum dipanggil
        if ($daftarPoli->status_antrian === 'menunggu') {

            return 'Silakan panggil pasien terlebih dahulu melalui Dashboard Dokter.';

        }


        // Pasien sudah dipanggil tetapi belum dimulai
        if ($daftarPoli->status_antrian === 'dipanggil') {

            return 'Silakan klik tombol Mulai Periksa pada Dashboard Dokter.';

        }


        // Memastikan status pemeriksaan valid
        if ($daftarPoli->status_antrian !== 'diperiksa') {

            return 'Status antrean pasien tidak valid.';

        }


        // Memastikan proses pemanggilan sudah dilakukan
        if (
            !$daftarPoli->waktu_panggil
            || !$daftarPoli->waktu_mulai
        ) {

            return 'Data waktu pemanggilan atau pemeriksaan belum lengkap.';

        }

        return null;
    }


    // ==============================
    // HALAMAN DAFTAR PASIEN
    // ==============================

    public function index()
    {
        $hariIni = now('Asia/Jakarta')->toDateString();

        $daftarPasien = $this->pasienDokter()
            ->with([
                'pasien',
                'jadwalPeriksa',
                'periksas',
            ])

            // Mendahulukan pemeriksaan hari ini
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
            ->orderBy('id_jadwal')
            ->orderBy('no_antrian')
            ->get();

        return view(
            'dokter.periksa-pasien.index',
            compact(
                'daftarPasien',
                'hariIni'
            )
        );
    }


    // ==============================
    // FORM PEMERIKSAAN PASIEN
    // ==============================

    public function create($id)
    {
        $hariIni = now('Asia/Jakarta')->toDateString();


        // Memastikan pasien milik dokter yang login
        $daftarPoli = $this->pasienDokter()
            ->with([
                'pasien',
                'jadwalPeriksa.dokter.poli',
            ])
            ->findOrFail($id);


        // Memeriksa status antrean
        $error = $this->cekPemeriksaan(
            $daftarPoli,
            $hariIni
        );

        if ($error !== null) {

            return redirect()
                ->route('dokter.dashboard')
                ->with('antrian_error', $error);

        }


        // Mengambil obat yang stoknya masih tersedia
        $obats = Obat::where('stok', '>', 0)
            ->orderBy('nama_obat')
            ->get();


        // Biaya jasa dokter
        $biayaJasa = self::BIAYA_JASA;


        return view(
            'dokter.periksa-pasien.create',
            compact(
                'obats',
                'id',
                'daftarPoli',
                'biayaJasa'
            )
        );
    }


    // ==============================
    // SIMPAN PEMERIKSAAN PASIEN
    // ==============================

    public function store(Request $request)
    {
        // ==============================
        // VALIDASI INPUT
        // ==============================

        $data = $request->validate([

            'id_daftar_poli' => [
                'required',
                'integer',
                'min:1',
            ],

            'obat_json' => [
                'bail',
                'required',
                'string',
                'json',
                'regex:/^\s*\[/',
            ],

            'catatan' => [
                'nullable',
                'string',
            ],

        ], [

            'id_daftar_poli.required' =>
                'Data pendaftaran pasien wajib tersedia.',

            'id_daftar_poli.integer' =>
                'ID pendaftaran tidak valid.',

            'obat_json.required' =>
                'Data resep obat wajib tersedia.',

            'obat_json.json' =>
                'Format data obat tidak valid.',

            'obat_json.regex' =>
                'Daftar obat harus berbentuk array.',

            'catatan.string' =>
                'Catatan pemeriksaan tidak valid.',

        ]);


        // ==============================
        // MENGUBAH JSON MENJADI ARRAY
        // ==============================

        $daftarObat = json_decode(
            $data['obat_json'],
            true,
            512,
            JSON_THROW_ON_ERROR
        );


        // ==============================
        // VALIDASI RESEP OBAT
        // ==============================

        $validator = Validator::make([

            'obat' => $daftarObat,

        ], [

            'obat' => [
                'present',
                'array',
            ],

            'obat.*.id' => [
                'required',
                'integer',
                'min:1',
                'distinct',
            ],

            'obat.*.jumlah' => [
                'required',
                'integer',
                'min:1',
            ],

        ], [

            'obat.*.id.required' =>
                'Data obat tidak lengkap.',

            'obat.*.id.integer' =>
                'ID obat tidak valid.',

            'obat.*.id.distinct' =>
                'Obat yang sama tidak boleh dimasukkan dua kali.',

            'obat.*.jumlah.required' =>
                'Jumlah obat wajib diisi.',

            'obat.*.jumlah.integer' =>
                'Jumlah obat harus berupa angka bulat.',

            'obat.*.jumlah.min' =>
                'Jumlah obat minimal 1 unit.',

        ]);

        if ($validator->fails()) {

            throw ValidationException::withMessages([

                'obat_json' => $validator->errors()->first(),

            ]);

        }


        // ==============================
        // TRANSAKSI DATABASE
        // ==============================

        $error = DB::transaction(function () use (
            $data,
            $daftarObat
        ) {

            // Mengunci data pendaftaran
            $daftarPoli = $this->pasienDokter()
                ->lockForUpdate()
                ->findOrFail($data['id_daftar_poli']);


            // Menggunakan waktu Indonesia Barat
            $waktuPeriksa = now('Asia/Jakarta');

            $hariIni = $waktuPeriksa->toDateString();


            // Memeriksa kembali status pasien
            $error = $this->cekPemeriksaan(
                $daftarPoli,
                $hariIni
            );

            if ($error !== null) {
                return $error;
            }


            // ==============================
            // MENGHITUNG BIAYA PEMERIKSAAN
            // ==============================

            $biayaJasa = self::BIAYA_JASA;

            $totalObat = 0;

            $detailObat = [];


            // Mengambil seluruh ID obat
            $idObat = array_column(
                $daftarObat,
                'id'
            );


            // Mengunci stok obat yang dipilih
            $obats = Obat::query()
                ->whereIn('id', $idObat)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');


            // ==============================
            // MEMERIKSA STOK OBAT
            // ==============================

            foreach ($daftarObat as $item) {

                $obat = $obats->get(
                    (int) $item['id']
                );

                $jumlah = (int) $item['jumlah'];


                // Memastikan obat tersedia
                if (!$obat) {

                    throw ValidationException::withMessages([

                        'obat_json' =>
                            'Salah satu data obat tidak ditemukan.',

                    ]);

                }


                // Memastikan stok mencukupi
                if ($obat->stok < $jumlah) {

                    throw ValidationException::withMessages([

                        'obat_json' =>
                            'Stok ' . $obat->nama_obat .
                            ' tidak mencukupi. Stok tersedia ' .
                            $obat->stok . ' unit.',

                    ]);

                }


                // Menghitung harga berdasarkan database
                $subtotal = $obat->harga * $jumlah;

                $totalObat += $subtotal;


                // Menyimpan sementara detail obat
                $detailObat[] = [

                    'obat' => $obat,
                    'jumlah' => $jumlah,

                ];

            }


            // Total biaya jasa dokter dan obat
            $totalBiaya = $biayaJasa + $totalObat;


            // ==============================
            // MENYIMPAN HASIL PEMERIKSAAN
            // ==============================

            $periksa = Periksa::create([

                'id_daftar_poli' => $daftarPoli->id,

                'tgl_periksa' => $waktuPeriksa,

                'catatan' => $data['catatan'] ?? null,

                'biaya_periksa' => $totalBiaya,

            ]);


            // ==============================
            // MENYIMPAN DETAIL RESEP OBAT
            // ==============================

            foreach ($detailObat as $item) {

                $obat = $item['obat'];

                $jumlah = $item['jumlah'];


                // Menyimpan detail obat
                DetailPeriksa::create([

                    'id_periksa' => $periksa->id,

                    'id_obat' => $obat->id,

                    'jumlah' => $jumlah,

                ]);


                // Mengurangi stok obat otomatis
                $berhasil = Obat::whereKey($obat->id)
                    ->where('stok', '>=', $jumlah)
                    ->decrement('stok', $jumlah);

                if ($berhasil !== 1) {

                    throw ValidationException::withMessages([

                        'obat_json' =>
                            'Stok obat berubah. Silakan periksa kembali resep.',

                    ]);

                }

            }


            // ==============================
            // UPDATE STATUS ANTRIAN SELESAI
            // ==============================

            $daftarPoli->status_antrian = 'selesai';

            if (!$daftarPoli->save()) {

                throw ValidationException::withMessages([

                    'id_daftar_poli' =>
                        'Status antrean gagal diperbarui.',

                ]);

            }

            return null;

        }, 3);


        // ==============================
        // NOTIFIKASI GAGAL
        // ==============================

        if ($error !== null) {

            return redirect()
                ->route('dokter.dashboard')
                ->with('antrian_error', $error);

        }


        // ==============================
        // NOTIFIKASI BERHASIL
        // ==============================

        return redirect()
            ->route('periksa-pasien.index')
            ->with(
                'success',
                'Pemeriksaan pasien berhasil disimpan dan status antrean telah selesai.'
            );
    }
}