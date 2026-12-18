<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Poli;
use App\Models\Obat;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah data poli
        $totalPoli = Poli::count();

        // Menghitung jumlah dokter
        $totalDokter = User::where('role', 'dokter')->count();

        // Menghitung jumlah pasien
        $totalPasien = User::where('role', 'pasien')->count();

        // Menghitung jumlah data obat
        $totalObat = Obat::count();

        // Menghitung keseluruhan stok obat
        $totalStok = Obat::sum('stok');

        // Menghitung obat yang stoknya habis
        $stokHabis = Obat::where('stok', '<=', 0)->count();

        // Menghitung obat yang masih tersedia
        $stokTersedia = Obat::where('stok', '>', 0)->count();

        // Mengambil seluruh data obat
        $obats = Obat::orderBy('stok', 'asc')
            ->orderBy('nama_obat', 'asc')
            ->get();

        // Mengambil data untuk grafik stok
        $grafikObat = Obat::orderBy('stok', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalPoli',
            'totalDokter',
            'totalPasien',
            'totalObat',
            'totalStok',
            'stokHabis',
            'stokTersedia',
            'obats',
            'grafikObat'
        ));
    }
}