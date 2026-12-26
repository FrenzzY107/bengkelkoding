<x-layouts.app title="Periksa Pasien">

    @php
        // ==============================
        // DATA DAN STATUS PEMERIKSAAN
        // ==============================

        $hariIni = $hariIni ?? now('Asia/Jakarta')->toDateString();

        $statusPasien = [];
        $giliranPertama = [];
        $antrianAktif = null;

        foreach ($daftarPasien as $dp) {

            $tanggal = $dp->getRawOriginal('tanggal_periksa');

            // Menentukan status setiap pendaftaran
            $status = match (true) {

                $dp->periksas->isNotEmpty()
                    || $dp->status_antrian === 'selesai'
                    => 'selesai',

                !$tanggal
                    => 'lama',

                $tanggal > $hariIni
                    => 'terjadwal',

                $tanggal < $hariIni
                    => 'terlewat',

                in_array($dp->status_antrian, [
                    'menunggu',
                    'dipanggil',
                    'diperiksa'
                ], true)
                    => $dp->status_antrian,

                default => 'lainnya',
            };

            $statusPasien[$dp->id] = $status;


            // Menentukan nomor antrean pertama setiap jadwal
            if ($status === 'menunggu') {

                if (
                    !isset($giliranPertama[$dp->id_jadwal])
                    || (int) $dp->no_antrian <
                        (int) $giliranPertama[$dp->id_jadwal]->no_antrian
                ) {

                    $giliranPertama[$dp->id_jadwal] = $dp;

                }
            }


            // Memeriksa antrean yang sedang dilayani
            if (
                !$antrianAktif
                && in_array($status, ['dipanggil', 'diperiksa'], true)
            ) {

                $antrianAktif = $dp;

            }
        }


        // ==============================
        // STATISTIK
        // ==============================

        $jumlahStatus = array_count_values($statusPasien);

        $totalPasien = $daftarPasien->count();

        $totalMenunggu = $jumlahStatus['menunggu'] ?? 0;

        $totalDilayani =
            ($jumlahStatus['dipanggil'] ?? 0)
            + ($jumlahStatus['diperiksa'] ?? 0);

        $totalSelesai = $jumlahStatus['selesai'] ?? 0;

        $totalMendatang = $jumlahStatus['terjadwal'] ?? 0;


        // ==============================
        // WARNA DAN IKON STATUS
        // ==============================

        $statusTampilan = [

            'menunggu' => [
                'Menunggu',
                'bg-amber-100 text-amber-700',
                'fa-clock'
            ],

            'dipanggil' => [
                'Dipanggil',
                'bg-blue-100 text-blue-700',
                'fa-bullhorn'
            ],

            'diperiksa' => [
                'Sedang Diperiksa',
                'bg-purple-100 text-purple-700',
                'fa-stethoscope'
            ],

            'selesai' => [
                'Sudah Diperiksa',
                'bg-green-100 text-green-700',
                'fa-circle-check'
            ],

            'terjadwal' => [
                'Terjadwal',
                'bg-cyan-100 text-cyan-700',
                'fa-calendar-check'
            ],

            'terlewat' => [
                'Jadwal Terlewat',
                'bg-red-100 text-red-700',
                'fa-calendar-xmark'
            ],

            'lama' => [
                'Tanggal Belum Tercatat',
                'bg-slate-100 text-slate-600',
                'fa-circle-info'
            ],

            'lainnya' => [
                'Status Tidak Tersedia',
                'bg-slate-100 text-slate-600',
                'fa-circle-question'
            ],

        ];

        $pesan = session('antrian_error')
            ?? session('message')
            ?? session('success');

        $pesanError = session()->has('antrian_error')
            || in_array(session('type'), ['danger', 'error'], true);
    @endphp


    {{-- ================= HEADER ================= --}}
    <div class="bg-gradient-to-r from-indigo-700 to-blue-600 rounded-2xl p-6 mb-6 text-white shadow-md">

        <div class="flex items-center justify-between gap-4">

            <div>

                <p class="text-indigo-200 text-sm mb-2">
                    SISTEM INFORMASI POLIKLINIK
                </p>

                <h1 class="text-3xl font-bold mb-2">
                    Pemeriksaan Pasien
                </h1>

                <p class="text-indigo-100">
                    Kelola antrean dan proses pemeriksaan pasien Anda.
                </p>

                <div class="flex flex-wrap gap-4 mt-4">

                    <p class="text-sm text-indigo-100">

                        <i class="fas fa-user-doctor mr-2"></i>

                        {{ auth()->user()->nama }}

                    </p>

                    <p class="text-sm text-indigo-100">

                        <i class="fas fa-calendar-days mr-2"></i>

                        {{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}

                    </p>

                </div>

            </div>

            <div class="hidden md:block">

                <i class="fas fa-stethoscope text-7xl text-white/30"></i>

            </div>

        </div>

    </div>


    {{-- ================= NOTIFIKASI ================= --}}
    @if ($pesan)

        <div id="pesanPeriksa"
            role="alert"
            data-error="{{ $pesanError ? '1' : '0' }}"
            class="alert mb-5 rounded-xl shadow-sm
                {{ $pesanError ? 'alert-error' : 'alert-success' }}">

            <i class="fas {{ $pesanError ? 'fa-circle-xmark' : 'fa-circle-check' }}"></i>

            <span>{{ $pesan }}</span>

        </div>

    @endif


    {{-- ================= STATISTIK ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

        {{-- TOTAL PENDAFTARAN --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Pendaftaran
                    </p>

                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $totalPasien }}
                    </h2>

                    <p class="text-xs text-blue-600 mt-2">
                        Seluruh kunjungan terdaftar
                    </p>

                </div>

                <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">

                    <i class="fas fa-users text-2xl"></i>

                </div>

            </div>

        </div>


        {{-- MENUNGGU --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Pasien Menunggu
                    </p>

                    <h2 class="text-3xl font-bold text-amber-600 mt-2">
                        {{ $totalMenunggu }}
                    </h2>

                    <p class="text-xs text-amber-600 mt-2">
                        Antrean hari ini
                    </p>

                </div>

                <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center">

                    <i class="fas fa-clock text-2xl"></i>

                </div>

            </div>

        </div>


        {{-- SEDANG DILAYANI --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Sedang Dilayani
                    </p>

                    <h2 class="text-3xl font-bold text-purple-600 mt-2">
                        {{ $totalDilayani }}
                    </h2>

                    <p class="text-xs text-purple-600 mt-2">
                        Dipanggil atau diperiksa hari ini
                    </p>

                </div>

                <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">

                    <i class="fas fa-stethoscope text-2xl"></i>

                </div>

            </div>

        </div>


        {{-- SELESAI --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Pemeriksaan Selesai
                    </p>

                    <h2 class="text-3xl font-bold text-green-600 mt-2">
                        {{ $totalSelesai }}
                    </h2>

                    <p class="text-xs text-green-600 mt-2">
                        Seluruh pemeriksaan selesai
                    </p>

                </div>

                <div class="w-14 h-14 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">

                    <i class="fas fa-circle-check text-2xl"></i>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= PASIEN AKTIF ================= --}}
    @if ($antrianAktif)

        <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-5 mb-6">

            <div class="flex items-center justify-between flex-wrap gap-4">

                <div class="flex items-center gap-5">

                    <div class="bg-indigo-600 text-white rounded-xl px-5 py-4 text-center">

                        <p class="text-xs mb-1">
                            ANTREAN
                        </p>

                        <h2 class="text-3xl font-bold">

                            {{ str_pad($antrianAktif->no_antrian, 3, '0', STR_PAD_LEFT) }}

                        </h2>

                    </div>

                    <div>

                        <h3 class="text-lg font-bold text-indigo-800">

                            {{ $antrianAktif->pasien?->nama ?? '-' }}

                        </h3>

                        <p class="text-sm text-indigo-600 mt-1">

                            @if ($antrianAktif->status_antrian === 'dipanggil')

                                <i class="fas fa-bullhorn mr-2"></i>

                                Pasien sedang dipanggil.

                            @else

                                <i class="fas fa-stethoscope mr-2"></i>

                                Pemeriksaan sedang berlangsung.

                            @endif

                        </p>

                    </div>

                </div>

                <a href="{{ route('dokter.dashboard') }}"
                    class="btn btn-primary btn-sm">

                    <i class="fas fa-gauge-high"></i>
                    Dashboard Dokter

                </a>

            </div>

        </div>

    @endif


    {{-- ================= TABEL PEMERIKSAAN ================= --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

        <div class="flex items-center justify-between flex-wrap gap-4 mb-6">

            <div>

                <h2 class="text-lg font-bold text-slate-800">

                    <i class="fas fa-clipboard-list text-indigo-600 mr-2"></i>

                    Daftar Pemeriksaan Pasien

                </h2>

                <p class="text-sm text-slate-500 mt-1">

                    Informasi pendaftaran dan perkembangan pemeriksaan pasien.

                </p>

            </div>

            <a href="{{ route('riwayat-pasien.index') }}"
                class="btn btn-primary btn-sm">

                <i class="fas fa-clock-rotate-left"></i>

                Riwayat Pasien

            </a>

        </div>


        {{-- ================= PENCARIAN DAN FILTER ================= --}}
        <div class="flex flex-col md:flex-row items-end gap-4 mb-5">

            {{-- PENCARIAN --}}
            <div class="w-full flex-1">

                <label for="cariPasien"
                    class="block text-sm font-semibold text-slate-700 mb-2">

                    Cari Pasien

                </label>

                <div class="relative">

                    <input type="search"
                        id="cariPasien"
                        placeholder="Cari nama pasien atau nomor rekam medis..."
                        class="input input-bordered w-full rounded-xl pl-11">

                    <i class="fas fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>

                </div>

            </div>


            {{-- FILTER STATUS --}}
            <div class="w-full md:w-64">

                <label for="filterStatus"
                    class="block text-sm font-semibold text-slate-700 mb-2">

                    Filter Status

                </label>

                <select id="filterStatus"
                    class="select select-bordered w-full rounded-xl">

                    <option value="">Semua Status</option>

                    @foreach ($statusTampilan as $key => $opsi)

                        <option value="{{ $key }}">
                            {{ $opsi[0] }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- RESET FILTER --}}
            <button type="button"
                id="resetFilter"
                class="btn bg-slate-100 hover:bg-slate-200 border-none text-slate-700 rounded-xl">

                <i class="fas fa-rotate-left"></i>

                Reset

            </button>

        </div>


        {{-- JUMLAH HASIL --}}
        <div class="flex items-center justify-between flex-wrap gap-3 mb-4">

            <p id="jumlahHasil"
                aria-live="polite"
                class="text-sm text-slate-500">

                {{ $totalPasien }} pendaftaran

            </p>

            <span class="bg-cyan-50 text-cyan-700 text-xs font-semibold px-3 py-2 rounded-lg">

                <i class="fas fa-calendar-days mr-1"></i>

                {{ $totalMendatang }} Jadwal Mendatang

            </span>

        </div>


        {{-- ================= TABEL ================= --}}
        <div class="overflow-x-auto">

            <table class="table w-full">

                <thead>

                    <tr class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">

                        <th>No. Antrean</th>
                        <th>Nama Pasien</th>
                        <th>Jadwal Pemeriksaan</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody id="tabelPasien">

                    @foreach ($daftarPasien as $dp)

                        @php
                            $jadwal = $dp->jadwalPeriksa;

                            $tanggal = $dp->getRawOriginal(
                                'tanggal_periksa'
                            );

                            $status = $statusPasien[$dp->id];

                            [$label, $warna, $ikon] =
                                $statusTampilan[$status];

                            $bolehPanggil =
                                $status === 'menunggu'
                                && !$antrianAktif
                                && isset($giliranPertama[$dp->id_jadwal])
                                && $giliranPertama[$dp->id_jadwal]->id === $dp->id;

                            $sedangAktif =
                                $antrianAktif?->id === $dp->id;
                        @endphp

                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition"
                            data-status="{{ $status }}"
                            data-cari="{{ $dp->pasien?->nama }} {{ $dp->pasien?->no_rm }}">

                            {{-- NOMOR ANTREAN --}}
                            <td class="py-5">

                                <span class="inline-block bg-indigo-100 text-indigo-700 px-3 py-2 rounded-lg font-bold">

                                    {{ str_pad($dp->no_antrian, 3, '0', STR_PAD_LEFT) }}

                                </span>

                            </td>


                            {{-- INFORMASI PASIEN --}}
                            <td>

                                <p class="font-semibold text-slate-800 whitespace-nowrap">

                                    {{ $dp->pasien?->nama ?? '-' }}

                                </p>

                                <p class="text-xs text-slate-500 mt-1">

                                    <i class="fas fa-id-card mr-1"></i>

                                    {{ $dp->pasien?->no_rm ?? '-' }}

                                </p>

                            </td>


                            {{-- TANGGAL DAN JADWAL --}}
                            <td>

                                <p class="font-medium text-slate-700 whitespace-nowrap">

                                    <i class="fas fa-calendar-days text-indigo-600 mr-1"></i>

                                    @if ($tanggal)

                                        {{ \Carbon\Carbon::parse($tanggal)
                                            ->locale('id')
                                            ->translatedFormat('l, d F Y') }}

                                    @else

                                        {{ $jadwal?->hari ?? '-' }}

                                    @endif

                                </p>

                                @if (!$tanggal)

                                    <p class="text-xs text-slate-400 mt-1">
                                        Tanggal belum tercatat
                                    </p>

                                @endif

                                @if ($jadwal)

                                    <p class="text-xs text-slate-500 mt-1 whitespace-nowrap">

                                        <i class="fas fa-clock text-indigo-500 mr-1"></i>

                                        {{ substr($jadwal->jam_mulai, 0, 5) }}
                                        -
                                        {{ substr($jadwal->jam_selesai, 0, 5) }}
                                        WIB

                                    </p>

                                @endif

                            </td>


                            {{-- KELUHAN --}}
                            <td class="text-slate-600 max-w-xs break-words">

                                {{ $dp->keluhan ?? '-' }}

                            </td>


                            {{-- STATUS DINAMIS --}}
                            <td>

                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap {{ $warna }}">

                                    <i class="fas {{ $ikon }}"></i>

                                    {{ $label }}

                                </span>

                            </td>


                            {{-- ================= AKSI ================= --}}
                            <td>

                                <div class="flex items-center gap-2 flex-wrap">

                                    {{-- PANGGIL PASIEN --}}
                                    @if ($bolehPanggil)

                                        <form method="POST"
                                            action="{{ route('dokter.antrian.panggil', $dp->id) }}">

                                            @csrf

                                            <button type="submit"
                                                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition whitespace-nowrap">

                                                <i class="fas fa-bullhorn"></i>

                                                Panggil

                                            </button>

                                        </form>


                                    {{-- PASIEN SEDANG DIPANGGIL --}}
                                    @elseif ($status === 'dipanggil' && $sedangAktif)

                                        {{-- PANGGIL ULANG --}}
                                        <form method="POST"
                                            action="{{ route('dokter.antrian.panggil', $dp->id) }}">

                                            @csrf

                                            <button type="submit"
                                                class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-xs font-semibold transition whitespace-nowrap">

                                                <i class="fas fa-bullhorn"></i>

                                                Panggil Ulang

                                            </button>

                                        </form>


                                        {{-- MULAI PERIKSA --}}
                                        @if ($dp->waktu_panggil)

                                            <form method="POST"
                                                action="{{ route('dokter.antrian.mulai', $dp->id) }}">

                                                @csrf

                                                <button type="submit"
                                                    class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition whitespace-nowrap">

                                                    <i class="fas fa-stethoscope"></i>

                                                    Mulai Periksa

                                                </button>

                                            </form>

                                        @endif


                                    {{-- SEDANG DIPERIKSA --}}
                                    @elseif ($status === 'diperiksa' && $sedangAktif)

                                        @if ($dp->waktu_panggil && $dp->waktu_mulai)

                                            <a href="{{ route('periksa-pasien.create', $dp->id) }}"
                                                class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition whitespace-nowrap">

                                                <i class="fas fa-file-medical"></i>

                                                Lanjut Periksa

                                            </a>

                                        @else

                                            <span class="text-xs font-semibold text-red-600">

                                                Data waktu belum lengkap

                                            </span>

                                        @endif


                                    {{-- SUDAH DIPERIKSA --}}
                                    @elseif ($status === 'selesai')

                                        <a href="{{ route('riwayat-pasien.index') }}"
                                            class="inline-flex items-center gap-2 bg-green-50 hover:bg-green-100 text-green-700 px-4 py-2 rounded-lg text-xs font-semibold transition whitespace-nowrap">

                                            <i class="fas fa-clock-rotate-left"></i>

                                            Buka Riwayat

                                        </a>


                                    {{-- JADWAL MENDATANG --}}
                                    @elseif ($status === 'terjadwal')

                                        <span class="inline-flex items-center gap-2 text-cyan-700 text-xs font-semibold whitespace-nowrap">

                                            <i class="fas fa-calendar-days"></i>

                                            Menunggu Jadwal

                                        </span>


                                    {{-- MENUNGGU GILIRAN --}}
                                    @elseif ($status === 'menunggu')

                                        <button type="button"
                                            disabled
                                            class="inline-flex items-center gap-2 bg-slate-100 text-slate-400 px-4 py-2 rounded-lg text-xs font-semibold cursor-not-allowed whitespace-nowrap">

                                            <i class="fas fa-lock"></i>

                                            Menunggu Giliran

                                        </button>


                                    {{-- JADWAL TERLEWAT --}}
                                    @elseif ($status === 'terlewat')

                                        <span class="text-red-500 text-xs font-semibold whitespace-nowrap">

                                            <i class="fas fa-calendar-xmark mr-1"></i>

                                            Jadwal Berakhir

                                        </span>


                                    {{-- DATA LAINNYA --}}
                                    @else

                                        <span class="text-slate-400 text-xs">

                                            Tidak tersedia

                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @endforeach


                    {{-- DATA KOSONG --}}
                    <tr id="dataKosong"
                        @if ($daftarPasien->isNotEmpty()) style="display: none;" @endif>

                        <td colspan="6" class="text-center py-14 text-slate-400">

                            <div class="flex flex-col items-center justify-center gap-3">

                                <i class="fas fa-inbox text-4xl"></i>

                                <h3 class="font-semibold text-slate-600">

                                    Data pasien tidak ditemukan

                                </h3>

                                <p class="text-sm">

                                    Belum ada data atau hasil pencarian yang sesuai.

                                </p>

                            </div>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>


    {{-- ================= KETERANGAN STATUS ================= --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

        <h2 class="text-lg font-bold text-slate-800 mb-5">

            <i class="fas fa-circle-info text-indigo-600 mr-2"></i>

            Keterangan Status Pemeriksaan

        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- MENUNGGU --}}
            <div class="bg-amber-50 rounded-xl p-4">

                <h3 class="font-semibold text-amber-700 mb-2">

                    <i class="fas fa-clock mr-1"></i>

                    Menunggu

                </h3>

                <p class="text-sm text-amber-600">

                    Pasien menunggu giliran pemeriksaan dokter.

                </p>

            </div>


            {{-- DIPANGGIL --}}
            <div class="bg-blue-50 rounded-xl p-4">

                <h3 class="font-semibold text-blue-700 mb-2">

                    <i class="fas fa-bullhorn mr-1"></i>

                    Dipanggil

                </h3>

                <p class="text-sm text-blue-600">

                    Pasien dipanggil menuju ruang pemeriksaan.

                </p>

            </div>


            {{-- SEDANG DIPERIKSA --}}
            <div class="bg-purple-50 rounded-xl p-4">

                <h3 class="font-semibold text-purple-700 mb-2">

                    <i class="fas fa-stethoscope mr-1"></i>

                    Sedang Diperiksa

                </h3>

                <p class="text-sm text-purple-600">

                    Dokter sedang melakukan pemeriksaan.

                </p>

            </div>


            {{-- SELESAI --}}
            <div class="bg-green-50 rounded-xl p-4">

                <h3 class="font-semibold text-green-700 mb-2">

                    <i class="fas fa-circle-check mr-1"></i>

                    Sudah Diperiksa

                </h3>

                <p class="text-sm text-green-600">

                    Pemeriksaan selesai dan hasil telah disimpan.

                </p>

            </div>

        </div>


        {{-- INFORMASI TAMBAHAN --}}
        <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 mt-5">

            <div class="flex items-start gap-3">

                <i class="fas fa-circle-info text-indigo-600 mt-1"></i>

                <div>

                    <h3 class="font-semibold text-indigo-800 mb-2">

                        Ketentuan Pemeriksaan

                    </h3>

                    <ul class="text-sm text-indigo-700 space-y-2 list-disc pl-4">

                        <li>
                            Pasien hanya dapat dipanggil pada tanggal pemeriksaan.
                        </li>

                        <li>
                            Pemanggilan mengikuti urutan nomor antrean setiap jadwal.
                        </li>

                        <li>
                            Dokter hanya dapat melayani satu antrean aktif dalam satu waktu.
                        </li>

                        <li>
                            Pemeriksaan yang sudah selesai dapat dilihat melalui menu Riwayat Pasien.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= JAVASCRIPT ================= --}}
    <script>
        (() => {

            // ==============================
            // PENCARIAN DAN FILTER PASIEN
            // ==============================

            const cari = document.getElementById('cariPasien');

            const filter = document.getElementById('filterStatus');

            const reset = document.getElementById('resetFilter');

            const hasil = document.getElementById('jumlahHasil');

            const kosong = document.getElementById('dataKosong');

            const baris = document.querySelectorAll(
                '#tabelPasien tr[data-status]'
            );


            function tampilkan() {

                const kata = cari.value.trim().toLowerCase();

                let jumlah = 0;

                baris.forEach(tr => {

                    const cocok =
                        tr.dataset.cari.toLowerCase().includes(kata)
                        && (
                            !filter.value ||
                            tr.dataset.status === filter.value
                        );

                    tr.style.display = cocok ? '' : 'none';

                    if (cocok) {
                        jumlah++;
                    }

                });

                kosong.style.display = jumlah ? 'none' : '';

                hasil.textContent =
                    jumlah + ' dari ' +
                    baris.length + ' pendaftaran';

            }


            // Pencarian otomatis
            cari.addEventListener('input', tampilkan);


            // Filter berdasarkan status
            filter.addEventListener('change', tampilkan);


            // Reset pencarian dan filter
            reset.addEventListener('click', () => {

                cari.value = '';

                filter.value = '';

                tampilkan();

                cari.focus();

            });


            tampilkan();


            // ==============================
            // NOTIFIKASI PEMERIKSAAN
            // ==============================

            const pesan = document.getElementById('pesanPeriksa');

            if (pesan) {

                const pesanSama = Array.from(
                    document.querySelectorAll('.alert')
                ).some(item => {

                    return item !== pesan
                        && item.textContent.trim() ===
                            pesan.textContent.trim();

                });

                // Menghindari notifikasi yang sama dari layout
                if (pesanSama) {

                    pesan.remove();

                } else if (pesan.dataset.error !== '1') {

                    setTimeout(() => {

                        pesan.style.transition = 'opacity 0.5s';

                        pesan.style.opacity = '0';

                        setTimeout(() => {

                            pesan.remove();

                        }, 500);

                    }, 4000);

                }

            }

        })();
    </script>

</x-layouts.app>