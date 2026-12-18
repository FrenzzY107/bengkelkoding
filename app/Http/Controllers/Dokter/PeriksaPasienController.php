<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with([
            'pasien',
            'jadwalPeriksa',
            'periksas'
        ])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        // Memastikan pasien terdaftar pada dokter yang sedang login
        $daftarPoli = DaftarPoli::whereHas(
            'jadwalPeriksa',
            function ($query) {
                $query->where('id_dokter', Auth::id());
            }
        )->findOrFail($id);

        // Mencegah pemeriksaan ganda
        if (Periksa::where('id_daftar_poli', $id)->exists()) {
            return redirect()
                ->route('periksa-pasien.index')
                ->with('error', 'Pasien sudah diperiksa.');
        }

        // Menampilkan obat yang masih memiliki stok
        $obats = Obat::where('stok', '>', 0)->get();

        return view(
            'dokter.periksa-pasien.create',
            compact('obats', 'id')
        );
    }

    public function store(Request $request)
    {
        // Validasi input pemeriksaan
        $request->validate([
            'id_daftar_poli' => 'required|integer|exists:daftar_poli,id',
            'obat_json' => 'required|json',
            'catatan' => 'nullable|string',
        ]);

        // Mengubah JSON menjadi array
        $daftarObat = json_decode($request->obat_json, true);

        // Validasi data obat dan jumlah
        Validator::make([
            'obat' => $daftarObat,
        ], [
            'obat' => 'present|array',
            'obat.*.id' => 'required|integer|distinct|exists:obat,id',
            'obat.*.jumlah' => 'required|integer|min:1',
        ])->validate();

        DB::transaction(function () use ($request, $daftarObat) {

            // Memastikan pasien merupakan pasien dokter yang login
            $daftarPoli = DaftarPoli::whereHas(
                'jadwalPeriksa',
                function ($query) {
                    $query->where('id_dokter', Auth::id());
                }
            )
                ->lockForUpdate()
                ->findOrFail($request->id_daftar_poli);

            // Mencegah pemeriksaan ganda
            if (Periksa::where('id_daftar_poli', $daftarPoli->id)->exists()) {
                throw ValidationException::withMessages([
                    'id_daftar_poli' => 'Pasien sudah pernah diperiksa.',
                ]);
            }

            // Biaya jasa pemeriksaan dokter
            $biayaJasa = 150000;

            // Total harga seluruh obat
            $totalObat = 0;

            $detailObat = [];

            // Urutkan ID untuk menjaga urutan penguncian data
            usort($daftarObat, function ($a, $b) {
                return $a['id'] <=> $b['id'];
            });

            // Memeriksa stok dan menghitung harga obat
            foreach ($daftarObat as $item) {

                $obat = Obat::lockForUpdate()
                    ->findOrFail($item['id']);

                $jumlah = (int) $item['jumlah'];

                // Validasi ketersediaan stok
                if ($obat->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'obat_json' =>
                            'Stok ' . $obat->nama_obat .
                            ' tidak mencukupi. Stok tersedia: ' .
                            $obat->stok . ' unit.',
                    ]);
                }

                // Menghitung subtotal berdasarkan harga database
                $subtotal = $obat->harga * $jumlah;

                $totalObat += $subtotal;

                $detailObat[] = [
                    'obat' => $obat,
                    'jumlah' => $jumlah,
                ];
            }

            // Menghitung total biaya pemeriksaan
            $totalBiaya = $biayaJasa + $totalObat;

            // Menyimpan hasil pemeriksaan
            $periksa = Periksa::create([
                'id_daftar_poli' => $daftarPoli->id,
                'tgl_periksa' => now(),
                'catatan' => $request->catatan,
                'biaya_periksa' => $totalBiaya,
            ]);

            // Menyimpan detail resep dan mengurangi stok
            foreach ($detailObat as $item) {

                $obat = $item['obat'];
                $jumlah = $item['jumlah'];

                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $obat->id,
                    'jumlah' => $jumlah,
                ]);

                // Mengurangi stok obat secara otomatis
                $obat->decrement('stok', $jumlah);
            }
        });

        return redirect()
            ->route('periksa-pasien.index')
            ->with(
                'success',
                'Data pemeriksaan berhasil disimpan dan stok obat berhasil diperbarui.'
            );
    }
}
