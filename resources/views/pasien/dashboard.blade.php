<x-layouts.app title="Dashboard Pasien">

    @php
        $formatNomor = static fn ($nomor) =>
            $nomor === null
                ? '-'
                : str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);

        $formatTanggal = static fn ($tanggal) =>
            $tanggal
                ? \Carbon\Carbon::parse($tanggal)
                    ->locale('id')
                    ->translatedFormat('l, d F Y')
                : 'Tanggal belum tercatat';

        $formatJam = static fn ($jadwal) =>
            $jadwal?->jam_mulai && $jadwal?->jam_selesai
                ? substr($jadwal->jam_mulai, 0, 5)
                    . ' - '
                    . substr($jadwal->jam_selesai, 0, 5)
                    . ' WIB'
                : '-';

        $antrianLainnya = $antrianAktif->whereNotIn(
            'id',
            $antrianHariIni->pluck('id')
                ->merge($antrianMendatang->pluck('id'))
                ->all()
        );
    @endphp


    {{-- ================= NOTIFIKASI PENDAFTARAN ================= --}}
    @if (session('message') || session('success'))

        <div class="alert alert-success mb-5 shadow-sm">
            <i class="fas fa-circle-check"></i>
            <span>
                {{ session('message') ?? session('success') }}
            </span>
        </div>

    @endif


    {{-- NOTIFIKASI OTOMATIS --}}
    <div
        id="pesan-live"
        role="alert"
        aria-atomic="true"
        class="fixed top-5 right-5 z-50 max-w-sm bg-indigo-700 text-white
               rounded-2xl shadow-xl p-5 font-semibold empty:hidden"></div>


    {{-- INFORMASI AUTO REFRESH --}}
    <div class="flex justify-end mb-3">

        <div class="inline-flex items-center gap-2 bg-green-50 border border-green-100 text-green-700 px-3 py-2 rounded-lg text-xs font-semibold">

            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>

            <span id="info-update">
                Pembaruan otomatis setiap 5 detik
            </span>

        </div>

    </div>


    {{-- ================= PANEL UTAMA ================= --}}
    <div id="panel-antrian"
        data-akun="{{ $pasien->id }}"
        data-selesai="{{ $totalSelesai }}">


        {{-- ================= HEADER ================= --}}
        <div id="header-pasien"
            class="bg-gradient-to-r from-indigo-700 to-blue-600 rounded-2xl p-6 mb-6 text-white shadow-md">

            <div class="flex items-center justify-between gap-4">

                <div>

                    <p class="text-indigo-200 text-sm mb-2">
                        SISTEM INFORMASI POLIKLINIK
                    </p>

                    <h1 class="text-3xl font-bold mb-2">
                        Selamat Datang, {{ $pasien->nama }}!
                    </h1>

                    <p class="text-indigo-100">
                        Pantau antrean, jadwal, dan hasil pemeriksaan Anda.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-4">

                        <p class="text-sm text-indigo-100">
                            <i class="fas fa-id-card mr-2"></i>
                            No. RM: {{ $pasien->no_rm ?? '-' }}
                        </p>

                        <p class="text-sm text-indigo-100">
                            <i class="fas fa-calendar-days mr-2"></i>
                            {{ $formatTanggal($hariIni) }}
                        </p>

                    </div>

                </div>

                <div class="hidden md:block">
                    <i class="fas fa-house-medical text-7xl text-white/30"></i>
                </div>

            </div>

        </div>


        {{-- ================= STATISTIK PASIEN ================= --}}
        <div id="statistik-pasien"
            class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

            {{-- TOTAL PENDAFTARAN --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Total Pendaftaran
                        </p>

                        <h2 class="text-3xl font-bold text-slate-800 mt-2">
                            {{ $totalPendaftaran }}
                        </h2>

                        <p class="text-xs text-blue-600 mt-2">
                            Seluruh pendaftaran
                        </p>

                    </div>

                    <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">

                        <i class="fas fa-clipboard-list text-2xl"></i>

                    </div>

                </div>

            </div>


            {{-- BELUM SELESAI --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Belum Selesai
                        </p>

                        <h2 class="text-3xl font-bold text-amber-600 mt-2">
                            {{ $totalMenunggu }}
                        </h2>

                        <p class="text-xs text-amber-600 mt-2">
                            Termasuk jadwal mendatang
                        </p>

                    </div>

                    <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center">

                        <i class="fas fa-clock text-2xl"></i>

                    </div>

                </div>

            </div>


            {{-- PEMERIKSAAN SELESAI --}}
            <a href="{{ route('pasien.riwayat.index') }}"
                class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Pemeriksaan Selesai
                        </p>

                        <h2 class="text-3xl font-bold text-green-600 mt-2">
                            {{ $totalSelesai }}
                        </h2>

                        <p class="text-xs text-green-600 mt-2">
                            Lihat riwayat
                        </p>

                    </div>

                    <div class="w-14 h-14 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">

                        <i class="fas fa-circle-check text-2xl"></i>

                    </div>

                </div>

            </a>


            {{-- TOTAL BIAYA --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

                <div class="flex items-center justify-between gap-2">

                    <div>

                        <p class="text-sm text-slate-500">
                            Total Biaya Periksa
                        </p>

                        <h2 class="text-xl font-bold text-purple-600 mt-2">

                            Rp {{ number_format($totalBiaya, 0, ',', '.') }}

                        </h2>

                        <p class="text-xs text-purple-600 mt-2">
                            Akumulasi biaya pemeriksaan
                        </p>

                    </div>

                    <div class="w-14 h-14 shrink-0 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">

                        <i class="fas fa-wallet text-2xl"></i>

                    </div>

                </div>

            </div>

        </div>


        {{-- ================= NOTIFIKASI ANTRIAN ================= --}}
        <div id="notifikasi-antrian">

            {{-- PASIEN DIPANGGIL --}}
            @if ($notifikasiAntrian && $notifikasiAntrian['status'] === 'dipanggil')

                <div
                    data-panggilan="{{ $notifikasiAntrian['id'] }}-{{ $notifikasiAntrian['waktu'] }}"
                    data-nomor="{{ $notifikasiAntrian['nomor'] }}"
                    data-poli="{{ $notifikasiAntrian['poli'] }}"
                    class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-2xl p-6 mb-6 shadow-lg">

                    <div class="flex flex-wrap items-center justify-between gap-6">

                        <div class="flex flex-wrap items-center gap-6">

                            <div class="bg-white/20 border border-white/30 rounded-2xl p-5 text-center min-w-36">

                                <p class="text-xs uppercase tracking-wider mb-2">
                                    Nomor Antrean
                                </p>

                                <h2 class="text-5xl font-bold">
                                    {{ $notifikasiAntrian['nomor'] }}
                                </h2>

                            </div>

                            <div>

                                <div class="flex items-center gap-3 mb-3">

                                    <i class="fas fa-bullhorn text-2xl animate-pulse"></i>

                                    <h2 class="text-2xl font-bold">
                                        Nomor Antrean Anda Dipanggil!
                                    </h2>

                                </div>

                                <p class="text-blue-100 mb-3">
                                    Silakan segera menuju ruang pemeriksaan.
                                </p>

                                <p class="text-sm mb-2">
                                    <i class="fas fa-hospital mr-2"></i>
                                    {{ $notifikasiAntrian['poli'] }}
                                </p>

                                <p class="text-sm mb-2">
                                    <i class="fas fa-user-doctor mr-2"></i>
                                    {{ $notifikasiAntrian['dokter'] }}
                                </p>

                                @if ($notifikasiAntrian['waktu'])

                                    <p class="text-sm">
                                        <i class="fas fa-clock mr-2"></i>
                                        Dipanggil pukul
                                        {{ $notifikasiAntrian['waktu'] }} WIB
                                    </p>

                                @endif

                            </div>

                        </div>

                        <div class="hidden lg:block">

                            <i class="fas fa-bell text-7xl text-white/30 animate-pulse"></i>

                        </div>

                    </div>

                </div>


            {{-- PASIEN SEDANG DIPERIKSA --}}
            @elseif ($notifikasiAntrian && $notifikasiAntrian['status'] === 'diperiksa')

                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-2xl p-6 mb-6 shadow-md">

                    <div class="flex items-center justify-between flex-wrap gap-4">

                        <div class="flex items-center gap-5">

                            <div class="w-16 h-16 rounded-xl bg-white/20 flex items-center justify-center">

                                <i class="fas fa-stethoscope text-3xl"></i>

                            </div>

                            <div>

                                <h2 class="text-xl font-bold mb-2">
                                    Pemeriksaan Sedang Berlangsung
                                </h2>

                                <p class="text-purple-100 text-sm mb-2">

                                    Anda sedang diperiksa oleh
                                    {{ $notifikasiAntrian['dokter'] }}

                                </p>

                                <p class="text-sm">

                                    <i class="fas fa-hospital mr-2"></i>
                                    {{ $notifikasiAntrian['poli'] }}

                                </p>

                            </div>

                        </div>

                        <div class="bg-white/20 rounded-xl px-6 py-4 text-center">

                            <p class="text-xs mb-1">
                                Nomor Antrean
                            </p>

                            <h3 class="text-3xl font-bold">
                                {{ $notifikasiAntrian['nomor'] }}
                            </h3>

                        </div>

                    </div>

                </div>


            {{-- MENUNGGU PEMERIKSAAN --}}
            @elseif ($totalMenungguHariIni > 0)

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 flex items-center justify-between flex-wrap gap-3">

                    <div class="flex items-center gap-3">

                        <i class="fas fa-bell text-amber-600 text-xl"></i>

                        <div>

                            <h3 class="font-semibold text-amber-800">
                                Menunggu Giliran Pemeriksaan
                            </h3>

                            <p class="text-sm text-amber-700">
                                Anda memiliki {{ $totalMenungguHariIni }}
                                antrean pemeriksaan hari ini.
                                Silakan menunggu panggilan dokter.
                            </p>

                        </div>

                    </div>

                    <a href="{{ route('pasien.riwayat.index') }}"
                        class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">

                        Lihat Pendaftaran

                    </a>

                </div>


            {{-- PEMERIKSAAN SELESAI HARI INI --}}
            @elseif ($totalSelesaiHariIni > 0)

                <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex items-center justify-between flex-wrap gap-3">

                    <div class="flex items-center gap-3">

                        <i class="fas fa-circle-check text-green-600 text-xl"></i>

                        <div>

                            <h3 class="font-semibold text-green-800">
                                Pemeriksaan Selesai
                            </h3>

                            <p class="text-sm text-green-700">
                                Hasil pemeriksaan Anda sudah tersedia.
                                Silakan lihat riwayat pemeriksaan.
                            </p>

                        </div>

                    </div>

                    <a href="{{ route('pasien.riwayat.index') }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">

                        Lihat Hasil Pemeriksaan

                    </a>

                </div>


            {{-- JADWAL MENDATANG --}}
            @elseif ($totalJadwalMendatang > 0)

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex items-center gap-3">

                    <i class="fas fa-calendar-check text-blue-600 text-xl"></i>

                    <div>

                        <h3 class="font-semibold text-blue-800">
                            Jadwal Pemeriksaan Mendatang
                        </h3>

                        <p class="text-sm text-blue-700">

                            Anda memiliki {{ $totalJadwalMendatang }}
                            jadwal pemeriksaan mendatang.
                            Panggilan antrean akan tersedia pada hari pemeriksaan.

                        </p>

                    </div>

                </div>


            {{-- TIDAK ADA ANTRIAN --}}
            @else

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex items-center justify-between flex-wrap gap-3">

                    <div class="flex items-center gap-3">

                        <i class="fas fa-circle-info text-blue-600 text-xl"></i>

                        <div>

                            <h3 class="font-semibold text-blue-800">
                                Belum Ada Antrean Aktif
                            </h3>

                            <p class="text-sm text-blue-700">
                                Silakan melakukan pendaftaran apabila ingin periksa.
                            </p>

                        </div>

                    </div>

                    <a href="{{ route('pasien.daftar') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">

                        <i class="fas fa-plus mr-1"></i>
                        Daftar Sekarang

                    </a>

                </div>

            @endif

        </div>


        {{-- ================= ANTRIAN DAN GRAFIK ================= --}}
        <div id="antrian-dan-grafik"
            class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

            {{-- ANTRIAN HARI INI --}}
            <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                <div class="flex items-center justify-between flex-wrap gap-3 mb-5">

                    <div>

                        <h2 class="text-lg font-bold text-slate-800">

                            <i class="fas fa-ticket text-indigo-600 mr-2"></i>
                            Antrean Pemeriksaan Hari Ini

                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Pantau nomor dan posisi antrean Anda.
                        </p>

                    </div>

                    <a href="{{ route('pasien.daftar') }}"
                        class="btn btn-primary btn-sm">

                        <i class="fas fa-plus"></i>
                        Daftar Periksa

                    </a>

                </div>


                <div class="space-y-5">

                    @forelse ($antrianHariIni as $antrian)

                        @php
                            $jadwal = $antrian->jadwalPeriksa;
                            $dokter = $jadwal?->dokter;
                            $status = $antrian->status_antrian;

                            $labelStatus = match ($status) {
                                'dipanggil' => 'Dipanggil',
                                'diperiksa' => 'Sedang Diperiksa',
                                'selesai' => 'Selesai',
                                default => 'Menunggu',
                            };
                        @endphp

                        <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-5">

                            <div class="flex flex-col sm:flex-row items-center gap-6">

                                {{-- NOMOR ANTRIAN --}}
                                <div class="bg-indigo-600 text-white rounded-2xl p-5 text-center min-w-36">

                                    <p class="text-xs text-indigo-100 mb-2">
                                        NOMOR ANTREAN
                                    </p>

                                    <h2 class="text-5xl font-bold">

                                        {{ $formatNomor($antrian->no_antrian) }}

                                    </h2>

                                    <p class="text-xs text-indigo-100 mt-3">
                                        {{ $labelStatus }}
                                    </p>

                                </div>


                                {{-- INFORMASI DOKTER --}}
                                <div class="flex-1 w-full space-y-3">

                                    <h3 class="text-lg font-bold text-slate-800">

                                        <i class="fas fa-hospital text-indigo-600 mr-2"></i>

                                        {{ $dokter?->poli?->nama_poli ?? '-' }}

                                    </h3>

                                    <p class="text-sm text-slate-600">

                                        <i class="fas fa-user-doctor text-indigo-600 mr-2 w-4"></i>

                                        {{ $dokter?->nama ?? '-' }}

                                    </p>

                                    <p class="text-sm text-slate-600">

                                        <i class="fas fa-calendar-days text-indigo-600 mr-2 w-4"></i>

                                        {{ $formatTanggal($antrian->tanggal_periksa) }}

                                    </p>

                                    <p class="text-sm text-slate-600">

                                        <i class="fas fa-clock text-indigo-600 mr-2 w-4"></i>

                                        {{ $formatJam($jadwal) }}

                                    </p>

                                    <p class="text-sm text-slate-600 break-words">

                                        <i class="fas fa-notes-medical text-indigo-600 mr-2 w-4"></i>

                                        {{ $antrian->keluhan ?? '-' }}

                                    </p>

                                </div>

                            </div>


                            {{-- INFORMASI POSISI ANTRIAN --}}
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6">

                                {{-- SEDANG DILAYANI --}}
                                <div class="bg-white border border-blue-100 rounded-xl p-4 text-center">

                                    <p class="text-xs text-slate-500 mb-2">
                                        Sedang Dilayani
                                    </p>

                                    <h3 class="text-3xl font-bold text-blue-600">

                                        {{ $formatNomor($antrian->nomor_sekarang) }}

                                    </h3>

                                </div>

                                {{-- PASIEN DI DEPAN --}}
                                <div class="bg-white border border-amber-100 rounded-xl p-4 text-center">

                                    <p class="text-xs text-slate-500 mb-2">
                                        Menunggu di Depan Anda
                                    </p>

                                    <h3 class="text-3xl font-bold text-amber-600">

                                        {{ $status === 'menunggu'
                                            ? $antrian->sisa_antrian
                                            : 0 }}

                                    </h3>

                                </div>

                                {{-- TOTAL ANTRIAN --}}
                                <div class="bg-white border border-purple-100 rounded-xl p-4 text-center">

                                    <p class="text-xs text-slate-500 mb-2">
                                        Antrean Aktif Sesi Ini
                                    </p>

                                    <h3 class="text-3xl font-bold text-purple-600">

                                        {{ $antrian->total_antrian }}

                                    </h3>

                                </div>

                            </div>


                            {{-- STATUS DINAMIS --}}
                            <div class="border-t border-indigo-200 mt-5 pt-4">

                                @if ($status === 'menunggu')

                                    <span class="inline-flex items-center gap-2 bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">

                                        <i class="fas fa-clock"></i>
                                        Menunggu Pemeriksaan

                                    </span>

                                    @if ($antrian->sisa_antrian > 0)

                                        <p class="text-sm text-slate-600 mt-3">

                                            Masih ada
                                            <strong>
                                                {{ $antrian->sisa_antrian }} pasien
                                            </strong>
                                            yang menunggu di depan Anda.

                                        </p>

                                    @else

                                        <p class="text-sm text-green-700 font-semibold mt-3">

                                            <i class="fas fa-circle-info mr-1"></i>

                                            Tidak ada pasien lain yang menunggu
                                            di depan Anda. Silakan bersiap.

                                        </p>

                                    @endif

                                @elseif ($status === 'dipanggil')

                                    <span class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">

                                        <i class="fas fa-bullhorn"></i>
                                        Sedang Dipanggil

                                    </span>

                                    <p class="text-sm text-blue-700 font-semibold mt-3">

                                        Nomor antrean Anda dipanggil.
                                        Silakan menuju ruang pemeriksaan.

                                    </p>

                                @elseif ($status === 'diperiksa')

                                    <span class="inline-flex items-center gap-2 bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">

                                        <i class="fas fa-stethoscope"></i>
                                        Sedang Diperiksa

                                    </span>

                                    <p class="text-sm text-purple-700 mt-3">

                                        Hasil pemeriksaan akan tersedia
                                        setelah dokter menyimpan pemeriksaan.

                                    </p>

                                @endif

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-14 text-slate-400">

                            <i class="fas fa-calendar-check text-5xl mb-4 text-indigo-300"></i>

                            <h3 class="font-semibold text-slate-600">
                                Tidak ada antrean aktif hari ini
                            </h3>

                            <p class="text-sm mt-2">
                                Jadwal pemeriksaan berikutnya dapat dilihat
                                pada bagian jadwal mendatang.
                            </p>

                            <a href="{{ route('pasien.daftar') }}"
                                class="btn btn-primary btn-sm mt-5">

                                <i class="fas fa-plus"></i>
                                Daftar Pemeriksaan

                            </a>

                        </div>

                    @endforelse

                </div>

            </div>


            {{-- ================= GRAFIK PEMERIKSAAN ================= --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                <h2 class="text-lg font-bold text-slate-800">

                    <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>
                    Status Pemeriksaan

                </h2>

                <p class="text-sm text-slate-500 mt-1 mb-6">
                    Persentase seluruh pemeriksaan Anda.
                </p>

                {{-- DIAGRAM LINGKARAN --}}
                <div class="flex justify-center mb-6">

                    <div class="w-40 h-40 rounded-full flex items-center justify-center"
                        style="background: {{ $totalPendaftaran > 0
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
                            {{ $totalSelesai }}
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
                            {{ $totalMenunggu }}
                        </span>

                    </div>

                </div>


                {{-- RINGKASAN HARI INI --}}
                <div class="border-t border-slate-200 mt-6 pt-5">

                    <h3 class="font-semibold text-slate-800 mb-4">
                        Ringkasan Hari Ini
                    </h3>

                    <div class="space-y-3 text-sm">

                        <div class="flex justify-between">
                            <span class="text-slate-500">Menunggu</span>
                            <span class="font-bold text-amber-600">
                                {{ $totalMenungguHariIni }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">Dipanggil</span>
                            <span class="font-bold text-blue-600">
                                {{ $totalDipanggilHariIni }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">Sedang Diperiksa</span>
                            <span class="font-bold text-purple-600">
                                {{ $totalDiperiksaHariIni }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">Selesai</span>
                            <span class="font-bold text-green-600">
                                {{ $totalSelesaiHariIni }}
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ================= JADWAL MENDATANG ================= --}}
        <div id="jadwal-mendatang"
            class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

            <div class="flex items-center justify-between flex-wrap gap-3 mb-6">

                <div>

                    <h2 class="text-lg font-bold text-slate-800">

                        <i class="fas fa-calendar-days text-indigo-600 mr-2"></i>
                        Jadwal Pemeriksaan Mendatang

                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Daftar pemeriksaan yang telah Anda jadwalkan.
                    </p>

                </div>

                <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-lg text-sm font-semibold">

                    {{ $totalJadwalMendatang }} Jadwal

                </span>

            </div>


            <div class="overflow-x-auto">

                <table class="table w-full">

                    <thead>

                        <tr class="bg-slate-100 text-slate-700">

                            <th>No. Antrean</th>
                            <th>Poli</th>
                            <th>Dokter</th>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Jam Praktik</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($antrianMendatang as $mendatang)

                            @php
                                $jadwalMendatang = $mendatang->jadwalPeriksa;
                                $dokterMendatang = $jadwalMendatang?->dokter;
                            @endphp

                            <tr class="hover:bg-slate-50 transition">

                                <td>

                                    <span class="bg-indigo-100 text-indigo-700 px-3 py-2 rounded-lg font-bold">

                                        {{ $formatNomor($mendatang->no_antrian) }}

                                    </span>

                                </td>

                                <td>

                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">

                                        {{ $dokterMendatang?->poli?->nama_poli ?? '-' }}

                                    </span>

                                </td>

                                <td class="font-semibold text-slate-800">

                                    {{ $dokterMendatang?->nama ?? '-' }}

                                </td>

                                <td>

                                    <i class="fas fa-calendar-days text-indigo-600 mr-2"></i>

                                    {{ $formatTanggal($mendatang->tanggal_periksa) }}

                                </td>

                                <td>

                                    <i class="fas fa-clock text-indigo-600 mr-2"></i>

                                    {{ $formatJam($jadwalMendatang) }}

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

                                    Belum ada jadwal pemeriksaan mendatang.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            @if ($totalJadwalMendatang > 0)

                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mt-5">

                    <p class="text-sm text-blue-700">

                        <i class="fas fa-circle-info mr-2"></i>

                        Jadwal akan masuk ke antrean aktif secara otomatis
                        ketika tanggal pemeriksaan tiba.

                    </p>

                </div>

            @endif

        </div>


        {{-- ================= PENDAFTARAN LAMA ================= --}}
        <div id="pendaftaran-lama">

            @if ($antrianLainnya->isNotEmpty())

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 mb-6">

                    <h3 class="font-semibold text-slate-700 mb-2">

                        <i class="fas fa-circle-info mr-2"></i>
                        Pendaftaran Lainnya

                    </h3>

                    <p class="text-sm text-slate-500 mb-3">

                        Terdapat pendaftaran yang belum selesai dan
                        tidak masuk antrean aktif hari ini.

                    </p>

                    @foreach ($antrianLainnya as $lama)

                        <div class="border-t border-slate-200 py-3 text-sm text-slate-600">

                            <p class="font-semibold">

                                {{ $lama->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}

                                — {{ $lama->jadwalPeriksa?->dokter?->nama ?? '-' }}

                            </p>

                            <p class="mt-1">

                                {{ $formatTanggal($lama->tanggal_periksa) }}

                                · No. Antrean {{ $formatNomor($lama->no_antrian) }}

                            </p>

                        </div>

                    @endforeach

                    <a href="{{ route('pasien.riwayat.index') }}"
                        class="btn btn-primary btn-sm mt-3">

                        Lihat Riwayat Pendaftaran

                    </a>

                </div>

            @endif

        </div>


        {{-- ================= RIWAYAT PEMERIKSAAN ================= --}}
        <div id="riwayat-pasien"
            class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

            <div class="flex items-center justify-between flex-wrap gap-3 mb-6">

                <div>

                    <h2 class="text-lg font-bold text-slate-800">

                        <i class="fas fa-clock-rotate-left text-indigo-600 mr-2"></i>
                        Riwayat Pemeriksaan Terakhir

                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Lima pemeriksaan terakhir Anda.
                    </p>

                </div>

                <a href="{{ route('pasien.riwayat.index') }}"
                    class="btn btn-primary btn-sm">

                    Lihat Semua
                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>


            <div class="overflow-x-auto">

                <table class="table w-full">

                    <thead>

                        <tr class="bg-slate-100 text-slate-700">

                            <th>No</th>
                            <th>Tanggal Periksa</th>
                            <th>Poli</th>
                            <th>Dokter</th>
                            <th>Biaya Periksa</th>
                            <th>Status</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($riwayatTerakhir as $periksa)

                            @php
                                $dokterRiwayat = $periksa->daftarPoli
                                    ?->jadwalPeriksa
                                    ?->dokter;
                            @endphp

                            <tr class="hover:bg-slate-50">

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>

                                    {{ $periksa->tgl_periksa
                                        ? \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i')
                                        : '-' }}

                                </td>

                                <td>

                                    {{ $dokterRiwayat?->poli?->nama_poli ?? '-' }}

                                </td>

                                <td class="font-semibold text-slate-700">

                                    {{ $dokterRiwayat?->nama ?? '-' }}

                                </td>

                                <td class="font-bold text-indigo-600">

                                    Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}

                                </td>

                                <td>

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">

                                        <i class="fas fa-circle-check mr-1"></i>
                                        Selesai

                                    </span>

                                </td>

                                <td>

                                    @if ($periksa->daftarPoli)

                                        <a href="{{ route('pasien.riwayat.show', $periksa->daftarPoli->id) }}"
                                            class="btn btn-primary btn-sm">

                                            <i class="fas fa-eye"></i>
                                            Detail

                                        </a>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-12 text-slate-400">

                                    <i class="fas fa-file-medical text-4xl mb-3 block"></i>

                                    Belum ada riwayat pemeriksaan.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- ================= AKSES CEPAT ================= --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

        <h2 class="text-lg font-bold text-slate-800 mb-5">

            <i class="fas fa-bolt text-indigo-600 mr-2"></i>
            Akses Cepat

        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <a href="{{ route('pasien.daftar') }}"
                class="bg-blue-50 hover:bg-blue-100 rounded-xl p-5 text-center transition-all">

                <i class="fas fa-calendar-plus text-blue-600 text-2xl mb-3"></i>

                <p class="text-sm font-semibold text-blue-700">
                    Pendaftaran Periksa
                </p>

            </a>

            <a href="{{ route('pasien.riwayat.index') }}"
                class="bg-green-50 hover:bg-green-100 rounded-xl p-5 text-center transition-all">

                <i class="fas fa-clock-rotate-left text-green-600 text-2xl mb-3"></i>

                <p class="text-sm font-semibold text-green-700">
                    Riwayat Pendaftaran
                </p>

            </a>

            <a href="{{ route('profile.index') }}"
                class="bg-purple-50 hover:bg-purple-100 rounded-xl p-5 text-center transition-all">

                <i class="fas fa-user text-purple-600 text-2xl mb-3"></i>

                <p class="text-sm font-semibold text-purple-700">
                    Profil Saya
                </p>

            </a>

        </div>

    </div>


    {{-- ================= AUTO REFRESH DAN NOTIFIKASI ================= --}}
    <script>
        (() => {

            const panel = document.getElementById('panel-antrian');
            const info = document.getElementById('info-update');
            const toast = document.getElementById('pesan-live');

            let sibuk = false;
            let sembunyikan;


            // Menampilkan notifikasi selama 8 detik
            function tampilkan(teks) {

                clearTimeout(sembunyikan);

                toast.textContent = teks;

                sembunyikan = setTimeout(() => {
                    toast.textContent = '';
                }, 8000);

            }


            // Mengambil data terbaru dari dashboard
            async function cek() {

                if (sibuk || document.hidden) return;

                sibuk = true;

                try {

                    const res = await fetch(location.href, {
                        cache: 'no-store',
                        headers: {
                            Accept: 'text/html'
                        },
                        signal: AbortSignal.timeout(10000)
                    });


                    // Memeriksa sesi login
                    if (
                        res.redirected ||
                        [401, 403, 419].includes(res.status)
                    ) {

                        panel.replaceChildren();

                        toast.textContent = '';

                        location.reload();

                        return;
                    }


                    if (!res.ok) {
                        throw new Error();
                    }


                    const doc = new DOMParser().parseFromString(
                        await res.text(),
                        'text/html'
                    );

                    const baru = doc.getElementById('panel-antrian');


                    // Memastikan akun masih sama
                    if (
                        !baru ||
                        baru.dataset.akun !== panel.dataset.akun
                    ) {

                        panel.replaceChildren();

                        toast.textContent = '';

                        location.reload();

                        return;
                    }


                    // Memeriksa perubahan panggilan
                    const lama = panel.querySelector(
                        '[data-panggilan]'
                    )?.dataset.panggilan;

                    const panggilan = baru.querySelector(
                        '[data-panggilan]'
                    )?.dataset;

                    const selesai =
                        Number(baru.dataset.selesai) >
                        Number(panel.dataset.selesai);


                    // Hanya memperbarui bagian yang berubah
                    for (const bagian of [...baru.children]) {

                        const target = document.getElementById(
                            bagian.id
                        );

                        if (
                            target &&
                            panel.contains(target) &&
                            !target.isEqualNode(bagian)
                        ) {

                            target.replaceWith(bagian);

                        }
                    }

                    panel.dataset.selesai = baru.dataset.selesai;


                    // Notifikasi ketika dokter memanggil pasien
                    if (
                        panggilan &&
                        panggilan.panggilan !== lama
                    ) {

                        tampilkan(
                            'Nomor ' +
                            panggilan.nomor +
                            ' dipanggil ke ' +
                            panggilan.poli +
                            '.'
                        );

                    } else if (selesai && !panggilan) {

                        tampilkan(
                            'Pemeriksaan selesai. Hasilnya bisa dilihat di Riwayat Pendaftaran.'
                        );

                    } else if (lama && !panggilan) {

                        toast.textContent = '';

                    }


                    // Menampilkan waktu pembaruan terakhir
                    info.textContent =
                        'Diperbarui pukul ' +
                        new Date().toLocaleTimeString(
                            'id-ID',
                            {
                                timeZone: 'Asia/Jakarta'
                            }
                        ) +
                        ' WIB';

                } catch {

                    info.textContent =
                        'Data belum diperbarui. Mencoba lagi dalam 5 detik.';

                } finally {

                    sibuk = false;

                }

            }


            // Memperbarui data setiap 5 detik
            setInterval(cek, 5000);


            // Memperbarui data ketika tab dibuka kembali
            document.addEventListener(
                'visibilitychange',
                cek
            );

        })();
    </script>

</x-layouts.app>