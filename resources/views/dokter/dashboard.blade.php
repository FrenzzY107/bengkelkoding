<x-layouts.app title="Dashboard Dokter">

    {{-- NOTIFIKASI PEMANGGILAN PASIEN --}}
@if (session('antrian_sukses'))

    <div id="notifikasiPanggilan"
        class="alert alert-success mb-5 shadow-sm transition-opacity duration-500">

        <i class="fas fa-circle-check"></i>

        <span>{{ session('antrian_sukses') }}</span>

    </div>

    <script>
        setTimeout(function () {

            const notifikasi = document.getElementById(
                'notifikasiPanggilan'
            );

            if (notifikasi) {
                notifikasi.style.opacity = '0';

                setTimeout(function () {
                    notifikasi.remove();
                }, 500);
            }

        }, 4000);
    </script>

@endif

    {{-- NOTIFIKASI ERROR --}}
    @if (session('antrian_error'))
        <div class="alert alert-error mb-5 shadow-sm">
            <i class="fas fa-circle-exclamation"></i>
            <span>{{ session('antrian_error') }}</span>
        </div>
    @endif

    <div id="panel-antrian" data-akun="{{ auth()->id() }}">

        @php
            $tanggalHariIni = now('Asia/Jakarta');

            $dataHarianSiap = isset(
                $totalPasienHariIni,
                $menungguHariIni,
                $dipanggilHariIni,
                $diperiksaHariIni,
                $selesaiHariIni,
                $pasienMendatang
            );

            $routeAntrianSiap =
                \Illuminate\Support\Facades\Route::has('dokter.antrian.panggil')
                && \Illuminate\Support\Facades\Route::has('dokter.antrian.mulai');

            $antrianSekarang = $antrianSekarang ?? $antrianPasien->first(
                fn ($item) => in_array(
                    $item->status_antrian,
                    ['dipanggil', 'diperiksa'],
                    true
                )
            );

            $nomorPertama = $antrianPasien
                ->where('status_antrian', 'menunggu')
                ->groupBy('id_jadwal')
                ->map(fn ($items) => $items->min('no_antrian'));
        @endphp


        {{-- ================= HEADER ================= --}}
        <div class="bg-gradient-to-r from-indigo-700 to-blue-600 rounded-2xl p-6 mb-6 text-white shadow-md">

            <div class="flex items-center justify-between gap-4">

                <div>

                    <p class="text-indigo-200 text-sm mb-2">
                        SISTEM INFORMASI POLIKLINIK
                    </p>

                    <h1 class="text-3xl font-bold mb-2">
                        Selamat Datang, {{ $dokter->nama }}!
                    </h1>

                    <p class="text-indigo-100">
                        Kelola antrean, jadwal praktik, dan pemeriksaan pasien Anda.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-4">

                        <p class="text-sm text-indigo-100">
                            <i class="fas fa-hospital mr-2"></i>
                            {{ $dokter->poli?->nama_poli ?? 'Belum memiliki poli' }}
                        </p>

                        <p class="text-sm text-indigo-100">
                            <i class="fas fa-calendar-days mr-2"></i>
                            {{ $tanggalHariIni->locale('id')->translatedFormat('l, d F Y') }}
                        </p>

                    </div>

                </div>

                <div class="hidden md:block">
                    <i class="fas fa-user-doctor text-7xl text-white/30"></i>
                </div>

            </div>

        </div>


        {{-- ================= STATISTIK KESELURUHAN ================= --}}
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


            {{-- BELUM SELESAI --}}
            <a href="{{ route('periksa-pasien.index') }}"
                class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-slate-500">
                            Belum Selesai
                        </p>

                        <h2 class="text-3xl font-bold text-amber-600 mt-2">
                            {{ $pasienMenunggu }}
                        </h2>

                        <p class="text-xs text-amber-600 mt-2">
                            Termasuk jadwal mendatang
                        </p>
                    </div>

                    <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>

                </div>

            </a>


            {{-- SELESAI --}}
            <a href="{{ route('riwayat-pasien.index') }}"
                class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-slate-500">
                            Pemeriksaan Selesai
                        </p>

                        <h2 class="text-3xl font-bold text-green-600 mt-2">
                            {{ $pasienSelesai }}
                        </h2>

                        <p class="text-xs text-green-600 mt-2">
                            Sudah diperiksa
                        </p>
                    </div>

                    <div class="w-14 h-14 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-circle-check text-2xl"></i>
                    </div>

                </div>

            </a>


            {{-- JADWAL --}}
            <a href="{{ route('jadwal-periksa.index') }}"
                class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-slate-500">
                            Jadwal Praktik
                        </p>

                        <h2 class="text-3xl font-bold text-purple-600 mt-2">
                            {{ $totalJadwal }}
                        </h2>

                        <p class="text-xs text-purple-600 mt-2">
                            Jadwal terdaftar
                        </p>
                    </div>

                    <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-days text-2xl"></i>
                    </div>

                </div>

            </a>

        </div>


        {{-- ================= CEK KESIAPAN SISTEM ================= --}}
        @if (!$dataHarianSiap)

            <div class="alert alert-warning mb-6">
                <i class="fas fa-triangle-exclamation"></i>
                <span>
                    Data antrean harian belum tersedia.
                    Periksa DashboardController dokter.
                </span>
            </div>

        @endif

        @if (!$routeAntrianSiap)

            <div class="alert alert-warning mb-6">
                <i class="fas fa-triangle-exclamation"></i>
                <span>
                    Route pemanggilan pasien belum tersedia.
                    Periksa konfigurasi routes/web.php.
                </span>
            </div>

        @endif


        @if ($dataHarianSiap)

            {{-- ================= STATISTIK HARI INI ================= --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

                <div class="flex items-center justify-between flex-wrap gap-3 mb-5">

                    <div>

                        <h2 class="text-lg font-bold text-slate-800">
                            <i class="fas fa-chart-column text-indigo-600 mr-2"></i>
                            Statistik Pemeriksaan Hari Ini
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $tanggalHariIni->locale('id')->translatedFormat('l, d F Y') }}
                        </p>

                    </div>

                    <div class="flex items-center gap-2 bg-green-50 text-green-700 px-3 py-2 rounded-lg text-xs font-semibold">

                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>

                        Pembaruan otomatis

                    </div>

                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4">

                    {{-- TOTAL HARI INI --}}
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">

                        <i class="fas fa-users text-blue-600 text-xl mb-3"></i>

                        <p class="text-sm text-blue-700">
                            Total Pasien
                        </p>

                        <h3 class="text-3xl font-bold text-blue-700 mt-2">
                            {{ $totalPasienHariIni }}
                        </h3>

                    </div>

                    {{-- MENUNGGU --}}
                    <div class="bg-amber-50 border border-amber-100 rounded-xl p-5">

                        <i class="fas fa-clock text-amber-600 text-xl mb-3"></i>

                        <p class="text-sm text-amber-700">
                            Menunggu
                        </p>

                        <h3 class="text-3xl font-bold text-amber-700 mt-2">
                            {{ $menungguHariIni }}
                        </h3>

                    </div>

                    {{-- DIPANGGIL --}}
                    <div class="bg-cyan-50 border border-cyan-100 rounded-xl p-5">

                        <i class="fas fa-bullhorn text-cyan-600 text-xl mb-3"></i>

                        <p class="text-sm text-cyan-700">
                            Dipanggil
                        </p>

                        <h3 class="text-3xl font-bold text-cyan-700 mt-2">
                            {{ $dipanggilHariIni }}
                        </h3>

                    </div>

                    {{-- SEDANG DIPERIKSA --}}
                    <div class="bg-purple-50 border border-purple-100 rounded-xl p-5">

                        <i class="fas fa-stethoscope text-purple-600 text-xl mb-3"></i>

                        <p class="text-sm text-purple-700">
                            Sedang Diperiksa
                        </p>

                        <h3 class="text-3xl font-bold text-purple-700 mt-2">
                            {{ $diperiksaHariIni }}
                        </h3>

                    </div>

                    {{-- SELESAI --}}
                    <div class="bg-green-50 border border-green-100 rounded-xl p-5">

                        <i class="fas fa-circle-check text-green-600 text-xl mb-3"></i>

                        <p class="text-sm text-green-700">
                            Selesai
                        </p>

                        <h3 class="text-3xl font-bold text-green-700 mt-2">
                            {{ $selesaiHariIni }}
                        </h3>

                    </div>

                </div>

            </div>


            {{-- ================= ANTRIAN AKTIF ================= --}}
            @if ($antrianSekarang)

                <div class="bg-gradient-to-r from-indigo-700 to-blue-600 text-white rounded-2xl p-6 mb-6 shadow-md">

                    <div class="flex flex-wrap items-center justify-between gap-6">

                        <div class="flex items-center flex-wrap gap-6">

                            <div class="bg-white/20 border border-white/30 rounded-xl p-5 text-center min-w-32">

                                <p class="text-xs uppercase tracking-wider mb-2">
                                    Nomor Antrean
                                </p>

                                <h2 class="text-5xl font-bold">
                                    {{ str_pad($antrianSekarang->no_antrian, 3, '0', STR_PAD_LEFT) }}
                                </h2>

                            </div>

                            <div>

                                <p class="text-indigo-100 text-sm mb-2">

                                    @if ($antrianSekarang->status_antrian === 'dipanggil')

                                        <i class="fas fa-bullhorn mr-2"></i>
                                        PASIEN SEDANG DIPANGGIL

                                    @else

                                        <i class="fas fa-stethoscope mr-2"></i>
                                        PASIEN SEDANG DIPERIKSA

                                    @endif

                                </p>

                                <h2 class="text-2xl font-bold mb-2">
                                    {{ $antrianSekarang->pasien?->nama ?? '-' }}
                                </h2>

                                <p class="text-sm text-indigo-100 mb-1">
                                    <i class="fas fa-hospital mr-2"></i>
                                    {{ $dokter->poli?->nama_poli ?? '-' }}
                                </p>

                                <p class="text-sm text-indigo-100">
                                    <i class="fas fa-notes-medical mr-2"></i>
                                    {{ $antrianSekarang->keluhan ?? '-' }}
                                </p>

                            </div>

                        </div>

                        <div class="flex flex-wrap gap-3">

                            @if ($antrianSekarang->status_antrian === 'dipanggil' && $routeAntrianSiap)

                                {{-- PANGGIL ULANG --}}
                                <form method="POST"
                                    action="{{ route('dokter.antrian.panggil', $antrianSekarang->id) }}">

                                    @csrf

                                    <button type="submit"
                                        class="bg-amber-500 hover:bg-amber-600 text-white px-5 py-3 rounded-xl font-semibold transition">

                                        <i class="fas fa-bullhorn mr-2"></i>
                                        Panggil Ulang

                                    </button>

                                </form>

                                {{-- MULAI PERIKSA --}}
                                <form method="POST"
                                    action="{{ route('dokter.antrian.mulai', $antrianSekarang->id) }}">

                                    @csrf

                                    <button type="submit"
                                        class="bg-green-500 hover:bg-green-600 text-white px-5 py-3 rounded-xl font-semibold transition">

                                        <i class="fas fa-stethoscope mr-2"></i>
                                        Mulai Periksa

                                    </button>

                                </form>

                            @elseif ($antrianSekarang->status_antrian === 'diperiksa')

                                <a href="{{ route('periksa-pasien.create', $antrianSekarang->id) }}"
                                    class="bg-white hover:bg-slate-100 text-indigo-700 px-5 py-3 rounded-xl font-semibold transition">

                                    <i class="fas fa-file-medical mr-2"></i>
                                    Lanjut Periksa

                                </a>

                            @endif

                        </div>

                    </div>

                </div>

            @elseif ($menungguHariIni > 0)

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 flex items-center gap-3">

                    <i class="fas fa-bell text-amber-600 text-xl"></i>

                    <div>

                        <h3 class="font-semibold text-amber-800">
                            Pasien Menunggu Pemeriksaan
                        </h3>

                        <p class="text-sm text-amber-700">
                            Terdapat {{ $menungguHariIni }} pasien yang
                            menunggu pemeriksaan hari ini.
                        </p>

                    </div>

                </div>

            @else

                <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex items-center gap-3">

                    <i class="fas fa-circle-check text-green-600 text-xl"></i>

                    <div>

                        <h3 class="font-semibold text-green-800">
                            Tidak Ada Antrean Aktif
                        </h3>

                        <p class="text-sm text-green-700">
                            Saat ini tidak ada pasien yang menunggu pemeriksaan hari ini.
                        </p>

                    </div>

                </div>

            @endif


            {{-- ================= ANTRIAN HARI INI ================= --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

                <div class="flex items-center justify-between flex-wrap gap-3 mb-6">

                    <div>

                        <h2 class="text-lg font-bold text-slate-800">
                            <i class="fas fa-list-ol text-indigo-600 mr-2"></i>
                            Antrean Pasien Hari Ini
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Panggil pasien sesuai urutan nomor antrean.
                        </p>

                    </div>

                    <a href="{{ route('periksa-pasien.index') }}"
                        class="btn btn-primary btn-sm">

                        Lihat Semua
                        <i class="fas fa-arrow-right"></i>

                    </a>

                </div>

                <div class="overflow-x-auto">

                    <table class="table w-full">

                        <thead>

                            <tr class="bg-slate-100 text-slate-700">

                                <th>No. Antrean</th>
                                <th>Nama Pasien</th>
                                <th>Jadwal</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($antrianPasien as $antrian)

                                @php
                                    $bolehPanggil =
                                        !$antrianSekarang
                                        && $routeAntrianSiap
                                        && $antrian->status_antrian === 'menunggu'
                                        && (int) $antrian->no_antrian ===
                                            (int) $nomorPertama->get($antrian->id_jadwal);
                                @endphp

                                <tr class="hover:bg-slate-50 transition">

                                    {{-- NOMOR ANTRIAN --}}
                                    <td>

                                        <span class="bg-indigo-100 text-indigo-700 px-3 py-2 rounded-lg font-bold">

                                            {{ str_pad($antrian->no_antrian, 3, '0', STR_PAD_LEFT) }}

                                        </span>

                                    </td>

                                    {{-- NAMA PASIEN --}}
                                    <td>

                                        <p class="font-semibold text-slate-800">
                                            {{ $antrian->pasien?->nama ?? '-' }}
                                        </p>

                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $antrian->pasien?->no_rm ?? '-' }}
                                        </p>

                                    </td>

                                    {{-- JADWAL --}}
                                    <td>

                                        <p class="font-medium text-slate-700">

                                            {{ $tanggalHariIni->locale('id')->translatedFormat('l, d F Y') }}

                                        </p>

                                        <p class="text-xs text-slate-500 mt-1">

                                            <i class="fas fa-clock mr-1"></i>

                                            {{ substr($antrian->jadwalPeriksa?->jam_mulai ?? '', 0, 5) }}
                                            -
                                            {{ substr($antrian->jadwalPeriksa?->jam_selesai ?? '', 0, 5) }}
                                            WIB

                                        </p>

                                    </td>

                                    {{-- KELUHAN --}}
                                    <td class="text-slate-600">

                                        {{ \Illuminate\Support\Str::limit($antrian->keluhan ?? '-', 40) }}

                                    </td>

                                    {{-- STATUS DINAMIS --}}
                                    <td>

                                        @if ($antrian->status_antrian === 'menunggu')

                                            <span class="inline-flex items-center gap-2 bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">

                                                <i class="fas fa-clock"></i>
                                                Menunggu

                                            </span>

                                        @elseif ($antrian->status_antrian === 'dipanggil')

                                            <span class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">

                                                <i class="fas fa-bullhorn"></i>
                                                Dipanggil

                                            </span>

                                        @elseif ($antrian->status_antrian === 'diperiksa')

                                            <span class="inline-flex items-center gap-2 bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">

                                                <i class="fas fa-stethoscope"></i>
                                                Sedang Diperiksa

                                            </span>

                                        @elseif ($antrian->status_antrian === 'selesai')

                                            <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">

                                                <i class="fas fa-circle-check"></i>
                                                Selesai

                                            </span>

                                        @else

                                            <span class="text-xs text-slate-400">
                                                Status belum tersedia
                                            </span>

                                        @endif

                                    </td>

                                    {{-- AKSI --}}
                                    <td>

                                        @if ($bolehPanggil)

                                            <form method="POST"
                                                action="{{ route('dokter.antrian.panggil', $antrian->id) }}">

                                                @csrf

                                                <button type="submit"
                                                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition">

                                                    <i class="fas fa-bullhorn"></i>
                                                    Panggil

                                                </button>

                                            </form>

                                        @elseif ($antrian->status_antrian === 'dipanggil' && $routeAntrianSiap)

                                            <form method="POST"
                                                action="{{ route('dokter.antrian.mulai', $antrian->id) }}">

                                                @csrf

                                                <button type="submit"
                                                    class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-lg transition">

                                                    <i class="fas fa-stethoscope"></i>
                                                    Mulai Periksa

                                                </button>

                                            </form>

                                        @elseif ($antrian->status_antrian === 'diperiksa')

                                            <a href="{{ route('periksa-pasien.create', $antrian->id) }}"
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-lg transition">

                                                <i class="fas fa-file-medical"></i>
                                                Lanjut Periksa

                                            </a>

                                        @else

                                            <button type="button" disabled
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-400 text-xs font-semibold rounded-lg cursor-not-allowed">

                                                <i class="fas fa-lock"></i>
                                                Menunggu Giliran

                                            </button>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center py-12 text-slate-400">

                                        <i class="fas fa-circle-check text-4xl mb-3 block text-green-500"></i>

                                        Tidak ada antrean pemeriksaan hari ini.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- ================= JADWAL MENDATANG ================= --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

                <div class="flex items-center justify-between flex-wrap gap-3 mb-6">

                    <div>

                        <h2 class="text-lg font-bold text-slate-800">
                            <i class="fas fa-calendar-days text-indigo-600 mr-2"></i>
                            Jadwal Pasien Mendatang
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Pasien yang sudah mendaftar untuk tanggal berikutnya.
                        </p>

                    </div>

                    <span class="bg-indigo-100 text-indigo-700 font-semibold text-sm px-4 py-2 rounded-lg">
                        {{ $pasienMendatang->count() }} Pendaftaran
                    </span>

                </div>

                <div class="overflow-x-auto">

                    <table class="table w-full">

                        <thead>

                            <tr class="bg-slate-100 text-slate-700">

                                <th>No. Antrean</th>
                                <th>Nama Pasien</th>
                                <th>Tanggal Pemeriksaan</th>
                                <th>Jam Praktik</th>
                                <th>Keluhan</th>
                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($pasienMendatang as $mendatang)

                                <tr class="hover:bg-slate-50 transition">

                                    <td>

                                        <span class="bg-indigo-100 text-indigo-700 px-3 py-2 rounded-lg font-bold">

                                            {{ str_pad($mendatang->no_antrian, 3, '0', STR_PAD_LEFT) }}

                                        </span>

                                    </td>

                                    <td class="font-semibold text-slate-800">

                                        {{ $mendatang->pasien?->nama ?? '-' }}

                                    </td>

                                    <td>

                                        <span class="font-medium text-slate-700">

                                            <i class="fas fa-calendar-days text-indigo-600 mr-2"></i>

                                            {{ \Carbon\Carbon::parse($mendatang->tanggal_periksa)->locale('id')->translatedFormat('l, d F Y') }}

                                        </span>

                                    </td>

                                    <td class="text-slate-600">

                                        {{ substr($mendatang->jadwalPeriksa?->jam_mulai ?? '', 0, 5) }}
                                        -
                                        {{ substr($mendatang->jadwalPeriksa?->jam_selesai ?? '', 0, 5) }}
                                        WIB

                                    </td>

                                    <td>

                                        {{ \Illuminate\Support\Str::limit($mendatang->keluhan ?? '-', 40) }}

                                    </td>

                                    <td>

                                        <span class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">

                                            <i class="fas fa-calendar-check"></i>
                                            Terjadwal

                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center py-12 text-slate-400">

                                        <i class="fas fa-calendar-xmark text-4xl mb-3 block"></i>

                                        Belum ada jadwal pasien mendatang.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl mt-5 text-sm text-blue-700">

                    <i class="fas fa-circle-info mr-2"></i>

                    Pemanggilan pasien tersedia ketika tanggal pemeriksaan tiba.

                </div>

            </div>

        @endif


        {{-- ================= JADWAL DAN GRAFIK ================= --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

            {{-- JADWAL PRAKTIK --}}
            <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                <div class="flex items-center justify-between flex-wrap gap-3 mb-5">

                    <div>

                        <h2 class="text-lg font-bold text-slate-800">

                            <i class="fas fa-calendar-days text-indigo-600 mr-2"></i>
                            Jadwal Praktik Saya

                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Informasi jadwal pemeriksaan Anda.
                        </p>

                    </div>

                    <a href="{{ route('jadwal-periksa.index') }}"
                        class="btn btn-primary btn-sm">

                        Kelola Jadwal

                    </a>

                </div>

                <div class="space-y-4">

                    @forelse ($jadwals as $jadwal)

                        <div class="flex items-center justify-between gap-3 flex-wrap bg-indigo-50 border border-indigo-100 rounded-xl p-4">

                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 bg-indigo-600 text-white rounded-xl flex items-center justify-center">

                                    <i class="fas fa-calendar-check text-xl"></i>

                                </div>

                                <div>

                                    <h3 class="font-bold text-slate-800">
                                        {{ ucfirst($jadwal->hari) }}
                                    </h3>

                                    <p class="text-sm text-slate-500">
                                        {{ $dokter->poli?->nama_poli ?? '-' }}
                                    </p>

                                </div>

                            </div>

                            <div class="text-right">

                                <span class="font-semibold text-indigo-700">

                                    <i class="fas fa-clock mr-1"></i>

                                    {{ substr($jadwal->jam_mulai, 0, 5) }}
                                    -
                                    {{ substr($jadwal->jam_selesai, 0, 5) }}
                                    WIB

                                </span>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-12 text-slate-400">

                            <i class="fas fa-calendar-xmark text-4xl mb-3"></i>

                            <p>Belum ada jadwal praktik.</p>

                        </div>

                    @endforelse

                </div>

            </div>


            {{-- GRAFIK PEMERIKSAAN --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                <h2 class="text-lg font-bold text-slate-800">

                    <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>
                    Status Pemeriksaan

                </h2>

                <p class="text-sm text-slate-500 mt-1 mb-6">
                    Persentase seluruh pendaftaran.
                </p>

                <div class="flex justify-center mb-6">

                    <div class="w-40 h-40 rounded-full flex items-center justify-center"
                        style="background: {{ $totalPasien > 0
                            ? 'conic-gradient(#22c55e 0% '.$persentaseSelesai.'%, #f59e0b '.$persentaseSelesai.'% 100%)'
                            : '#e2e8f0' }};">

                        <div class="w-28 h-28 bg-white rounded-full flex flex-col items-center justify-center">

                            <span class="text-3xl font-bold text-slate-800">

                                {{ $persentaseSelesai }}%

                            </span>

                            <span class="text-xs text-slate-500">
                                Selesai
                            </span>

                        </div>

                    </div>

                </div>

                <div class="space-y-3">

                    <div class="flex items-center justify-between bg-green-50 rounded-lg p-3">

                        <div class="flex items-center gap-2">

                            <span class="w-3 h-3 bg-green-500 rounded-full"></span>

                            <span class="text-sm text-green-700">
                                Selesai
                            </span>

                        </div>

                        <span class="font-bold text-green-700">
                            {{ $pasienSelesai }}
                        </span>

                    </div>

                    <div class="flex items-center justify-between bg-amber-50 rounded-lg p-3">

                        <div class="flex items-center gap-2">

                            <span class="w-3 h-3 bg-amber-500 rounded-full"></span>

                            <span class="text-sm text-amber-700">
                                Belum Selesai
                            </span>

                        </div>

                        <span class="font-bold text-amber-700">
                            {{ $pasienMenunggu }}
                        </span>

                    </div>

                </div>

            </div>

        </div>


        {{-- ================= AKSES CEPAT ================= --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

            <h2 class="text-lg font-bold text-slate-800 mb-5">

                <i class="fas fa-bolt text-indigo-600 mr-2"></i>
                Akses Cepat

            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <a href="{{ route('jadwal-periksa.index') }}"
                    class="bg-blue-50 hover:bg-blue-100 rounded-xl p-5 text-center transition-all">

                    <i class="fas fa-calendar-days text-blue-600 text-2xl mb-3"></i>

                    <p class="text-sm font-semibold text-blue-700">
                        Jadwal Periksa
                    </p>

                </a>

                <a href="{{ route('periksa-pasien.index') }}"
                    class="bg-purple-50 hover:bg-purple-100 rounded-xl p-5 text-center transition-all">

                    <i class="fas fa-stethoscope text-purple-600 text-2xl mb-3"></i>

                    <p class="text-sm font-semibold text-purple-700">
                        Periksa Pasien
                    </p>

                </a>

                <a href="{{ route('riwayat-pasien.index') }}"
                    class="bg-green-50 hover:bg-green-100 rounded-xl p-5 text-center transition-all">

                    <i class="fas fa-clock-rotate-left text-green-600 text-2xl mb-3"></i>

                    <p class="text-sm font-semibold text-green-700">
                        Riwayat Pasien
                    </p>

                </a>

                <a href="{{ route('profile.index') }}"
                    class="bg-amber-50 hover:bg-amber-100 rounded-xl p-5 text-center transition-all">

                    <i class="fas fa-user text-amber-600 text-2xl mb-3"></i>

                    <p class="text-sm font-semibold text-amber-700">
                        Profil Saya
                    </p>

                </a>

            </div>

        </div>

    </div>


    {{-- ================= AUTO REFRESH ANTRIAN ================= --}}
    <script>
        (() => {

            const panel = document.getElementById('panel-antrian');

            if (!panel) return;

            let sedangSubmit = false;

            document.addEventListener('submit', function (event) {

                if (panel.contains(event.target)) {
                    sedangSubmit = true;
                }

            });

            window.addEventListener('pageshow', function () {
                sedangSubmit = false;
            });

            async function updateAntrian() {

                try {

                    if (document.hidden || sedangSubmit) return;

                    const response = await fetch(window.location.href, {
                        method: 'GET',
                        cache: 'no-store',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'text/html'
                        },
                        signal: AbortSignal.timeout(10000)
                    });

                    if (
                        response.redirected ||
                        [401, 403, 419].includes(response.status)
                    ) {
                        window.location.reload();
                        return;
                    }

                    if (!response.ok) return;

                    const html = await response.text();

                    const parser = new DOMParser();

                    const halamanBaru = parser.parseFromString(
                        html,
                        'text/html'
                    );

                    const panelBaru = halamanBaru.getElementById(
                        'panel-antrian'
                    );

                    if (
                        !panelBaru ||
                        panelBaru.dataset.akun !== panel.dataset.akun
                    ) {
                        window.location.reload();
                        return;
                    }

                    if (
                        !sedangSubmit &&
                        panel.innerHTML !== panelBaru.innerHTML
                    ) {
                        panel.replaceChildren(...panelBaru.childNodes);
                    }

                } catch (error) {

                    console.warn(
                        'Pembaruan antrean tertunda.',
                        error
                    );

                } finally {

                    setTimeout(updateAntrian, 5000);

                }

            }

            setTimeout(updateAntrian, 5000);

        })();
    </script>

</x-layouts.app>