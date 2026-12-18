<x-layouts.app title="Dashboard Admin">

    {{-- ================= HEADER ================= --}}
    <div class="bg-gradient-to-r from-indigo-700 to-blue-600 rounded-2xl p-6 mb-6 text-white shadow-md">

        <div class="flex items-center justify-between gap-4">

            <div>
                <p class="text-indigo-200 text-sm mb-2">
                    SISTEM INFORMASI POLIKLINIK
                </p>

                <h1 class="text-3xl font-bold mb-2">
                    Selamat Datang, {{ auth()->user()->nama }}!
                </h1>

                <p class="text-indigo-100">
                    Pantau informasi dan aktivitas Poliklinik dalam satu dashboard.
                </p>

                <p class="text-sm text-indigo-200 mt-4">
                    <i class="fas fa-calendar-days mr-2"></i>
                    {{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}
                </p>
            </div>

            <div class="hidden md:block">
                <i class="fas fa-hospital text-7xl text-white/30"></i>
            </div>

        </div>

    </div>


    {{-- ================= KARTU STATISTIK ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-6">

        {{-- TOTAL POLI --}}
        <a href="{{ route('polis.index') }}"
            class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">Total Poli</p>

                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $totalPoli }}
                    </h2>

                    <p class="text-xs text-blue-600 mt-2">
                        Lihat manajemen poli
                        <i class="fas fa-arrow-right ml-1"></i>
                    </p>
                </div>

                <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-hospital text-2xl"></i>
                </div>

            </div>

        </a>


        {{-- TOTAL DOKTER --}}
        <a href="{{ route('dokter.index') }}"
            class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">Total Dokter</p>

                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $totalDokter }}
                    </h2>

                    <p class="text-xs text-purple-600 mt-2">
                        Lihat manajemen dokter
                        <i class="fas fa-arrow-right ml-1"></i>
                    </p>
                </div>

                <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-doctor text-2xl"></i>
                </div>

            </div>

        </a>


        {{-- TOTAL PASIEN --}}
        <a href="{{ route('pasien.index') }}"
            class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">Total Pasien</p>

                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $totalPasien }}
                    </h2>

                    <p class="text-xs text-cyan-600 mt-2">
                        Lihat manajemen pasien
                        <i class="fas fa-arrow-right ml-1"></i>
                    </p>
                </div>

                <div class="w-14 h-14 bg-cyan-100 text-cyan-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-2xl"></i>
                </div>

            </div>

        </a>


        {{-- TOTAL OBAT --}}
        <a href="{{ route('obat.index') }}"
            class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 hover:shadow-lg transition-all">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">Total Data Obat</p>

                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $totalObat }}
                    </h2>

                    <p class="text-xs text-green-600 mt-2">
                        Lihat manajemen obat
                        <i class="fas fa-arrow-right ml-1"></i>
                    </p>
                </div>

                <div class="w-14 h-14 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-pills text-2xl"></i>
                </div>

            </div>

        </a>


        {{-- TOTAL STOK --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">Total Stok Obat</p>

                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ number_format($totalStok, 0, ',', '.') }}
                    </h2>

                    <p class="text-xs text-orange-600 mt-2">
                        Total unit obat tersedia
                    </p>
                </div>

                <div class="w-14 h-14 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-boxes-stacked text-2xl"></i>
                </div>

            </div>

        </div>


        {{-- STOK HABIS --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">Obat Stok Habis</p>

                    <h2 class="text-3xl font-bold text-red-600 mt-2">
                        {{ $stokHabis }}
                    </h2>

                    <p class="text-xs text-red-500 mt-2">
                        {{ $stokHabis > 0 ? 'Perlu pengisian stok' : 'Tidak ada stok habis' }}
                    </p>
                </div>

                <div class="w-14 h-14 bg-red-100 text-red-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-triangle-exclamation text-2xl"></i>
                </div>

            </div>

        </div>

    </div>


    {{-- ================= PERINGATAN STOK ================= --}}
    @if ($stokHabis > 0)

        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 flex items-center justify-between flex-wrap gap-3">

            <div class="flex items-center gap-3">

                <i class="fas fa-triangle-exclamation text-amber-600 text-xl"></i>

                <div>
                    <h3 class="font-semibold text-amber-800">
                        Perhatian Stok Obat
                    </h3>

                    <p class="text-sm text-amber-700">
                        Terdapat {{ $stokHabis }} data obat dengan stok habis.
                        Segera lakukan pengisian stok.
                    </p>
                </div>

            </div>

            <a href="{{ route('obat.index') }}"
                class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">

                Kelola Obat

            </a>

        </div>

    @endif


    {{-- ================= GRAFIK DAN STATUS STOK ================= --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

        {{-- GRAFIK STOK OBAT --}}
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

            <h2 class="text-lg font-bold text-slate-800">
                <i class="fas fa-chart-bar text-indigo-600 mr-2"></i>
                Grafik Stok Obat
            </h2>

            <p class="text-sm text-slate-500 mt-1 mb-6">
                Maksimal 10 data obat berdasarkan jumlah stok tertinggi.
            </p>

            @php
                $maxStok = max(1, (int) $grafikObat->max('stok'));
            @endphp

            <div class="space-y-5">

                @forelse ($grafikObat as $obat)

                    @php
                        $persentase = ($obat->stok / $maxStok) * 100;
                    @endphp

                    <div>

                        <div class="flex items-center justify-between gap-3 mb-2">

                            <span class="text-sm font-medium text-slate-700">
                                {{ $obat->nama_obat }}

                                @if ($obat->kemasan)
                                    <span class="text-xs text-slate-400">
                                        ({{ $obat->kemasan }})
                                    </span>
                                @endif
                            </span>

                            <span class="text-sm font-bold text-slate-700">
                                {{ $obat->stok }} unit
                            </span>

                        </div>

                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">

                            <div
                                class="h-3 rounded-full {{ $obat->stok <= 10 ? 'bg-amber-500' : 'bg-indigo-500' }}"
                                style="width: {{ $persentase }}%">
                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-10 text-slate-400">
                        <i class="fas fa-chart-bar text-4xl mb-3"></i>

                        <p>Belum ada data obat.</p>
                    </div>

                @endforelse

            </div>

        </div>


        {{-- RINGKASAN KETERSEDIAAN --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

            <h2 class="text-lg font-bold text-slate-800">
                <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>
                Status Stok
            </h2>

            <p class="text-sm text-slate-500 mt-1 mb-6">
                Ringkasan ketersediaan obat.
            </p>

            @php
                $persenTersedia = $totalObat > 0
                    ? round(($stokTersedia / $totalObat) * 100)
                    : 0;

                $persenHabis = $totalObat > 0
                    ? 100 - $persenTersedia
                    : 0;
            @endphp

            {{-- DIAGRAM LINGKARAN --}}
            <div class="flex justify-center mb-6">

                <div
                    class="w-40 h-40 rounded-full flex items-center justify-center"
                    style="background: {{ $totalObat > 0
                        ? 'conic-gradient(#22c55e 0% '.$persenTersedia.'%, #ef4444 '.$persenTersedia.'% 100%)'
                        : '#e2e8f0' }};">

                    <div class="w-28 h-28 bg-white rounded-full flex flex-col items-center justify-center">

                        <span class="text-3xl font-bold text-slate-800">
                            {{ $persenTersedia }}%
                        </span>

                        <span class="text-xs text-slate-500">
                            Tersedia
                        </span>

                    </div>

                </div>

            </div>


            <div class="space-y-3">

                <div class="flex items-center justify-between bg-green-50 rounded-lg p-3">

                    <div class="flex items-center gap-2">

                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>

                        <span class="text-sm text-green-700">
                            Tersedia
                        </span>

                    </div>

                    <span class="font-bold text-green-700">
                        {{ $stokTersedia }}
                    </span>

                </div>


                <div class="flex items-center justify-between bg-red-50 rounded-lg p-3">

                    <div class="flex items-center gap-2">

                        <span class="w-3 h-3 bg-red-500 rounded-full"></span>

                        <span class="text-sm text-red-700">
                            Stok Habis
                        </span>

                    </div>

                    <span class="font-bold text-red-700">
                        {{ $stokHabis }}
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= TABEL KETERSEDIAAN OBAT ================= --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

        <div class="flex items-center justify-between flex-wrap gap-3 mb-6">

            <div>

                <h2 class="text-lg font-bold text-slate-800">
                    <i class="fas fa-clipboard-list text-indigo-600 mr-2"></i>
                    Ketersediaan Obat
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Pantau harga dan jumlah stok obat di Poliklinik.
                </p>

            </div>

            <a href="{{ route('obat.index') }}"
                class="btn btn-primary btn-sm">

                <i class="fas fa-pills"></i>
                Kelola Obat

            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="table w-full">

                <thead>

                    <tr class="bg-slate-100 text-slate-700">

                        <th>No</th>
                        <th>Nama Obat</th>
                        <th>Kemasan</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($obats as $obat)

                        <tr class="hover:bg-slate-50">

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td class="font-semibold text-slate-700">
                                {{ $obat->nama_obat }}
                            </td>

                            <td>
                                {{ $obat->kemasan ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($obat->harga, 0, ',', '.') }}
                            </td>

                            <td class="font-bold">
                                {{ $obat->stok }} unit
                            </td>

                            <td>

                                @if ($obat->stok <= 0)

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Stok Habis
                                    </span>

                                @elseif ($obat->stok <= 10)

                                    <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Stok Menipis
                                    </span>

                                @else

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Tersedia
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center py-8 text-slate-400">
                                Belum ada data obat.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- ================= AKSES CEPAT ================= --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

        <h2 class="text-lg font-bold text-slate-800 mb-5">
            <i class="fas fa-bolt text-indigo-600 mr-2"></i>
            Akses Cepat
        </h2>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            <a href="{{ route('polis.index') }}"
                class="bg-blue-50 hover:bg-blue-100 rounded-xl p-5 text-center transition-all">

                <i class="fas fa-hospital text-blue-600 text-2xl mb-3"></i>

                <p class="text-sm font-semibold text-blue-700">
                    Manajemen Poli
                </p>

            </a>


            <a href="{{ route('dokter.index') }}"
                class="bg-purple-50 hover:bg-purple-100 rounded-xl p-5 text-center transition-all">

                <i class="fas fa-user-doctor text-purple-600 text-2xl mb-3"></i>

                <p class="text-sm font-semibold text-purple-700">
                    Manajemen Dokter
                </p>

            </a>


            <a href="{{ route('pasien.index') }}"
                class="bg-cyan-50 hover:bg-cyan-100 rounded-xl p-5 text-center transition-all">

                <i class="fas fa-users text-cyan-600 text-2xl mb-3"></i>

                <p class="text-sm font-semibold text-cyan-700">
                    Manajemen Pasien
                </p>

            </a>


            <a href="{{ route('obat.index') }}"
                class="bg-green-50 hover:bg-green-100 rounded-xl p-5 text-center transition-all">

                <i class="fas fa-pills text-green-600 text-2xl mb-3"></i>

                <p class="text-sm font-semibold text-green-700">
                    Manajemen Obat
                </p>

            </a>

        </div>

    </div>

</x-layouts.app>