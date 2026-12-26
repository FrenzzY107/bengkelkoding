<x-layouts.app title="Riwayat Pendaftaran">

    {{-- ================= HEADER ================= --}}
    <div class="bg-gradient-to-r from-indigo-700 to-blue-600 rounded-2xl p-6 mb-6 text-white shadow-md">

        <div class="flex items-center justify-between gap-4">

            <div>

                <p class="text-indigo-200 text-sm mb-2">
                    SISTEM INFORMASI POLIKLINIK
                </p>

                <h1 class="text-3xl font-bold mb-2">
                    Riwayat Pendaftaran Poli
                </h1>

                <p class="text-indigo-100">
                    Pantau jadwal dan riwayat pemeriksaan kesehatan Anda.
                </p>

            </div>

            <div class="hidden md:block">
                <i class="fas fa-clock-rotate-left text-7xl text-white/30"></i>
            </div>

        </div>

    </div>


    {{-- ================= TABEL RIWAYAT ================= --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

        <div class="flex items-center justify-between flex-wrap gap-3 mb-6">

            <div>

                <h2 class="text-lg font-bold text-slate-800">

                    <i class="fas fa-clipboard-list text-indigo-600 mr-2"></i>
                    Riwayat Pendaftaran

                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Informasi pendaftaran dan hasil pemeriksaan Anda.
                </p>

            </div>

            <a href="{{ route('pasien.daftar') }}"
                class="btn btn-primary btn-sm rounded-lg">

                <i class="fas fa-plus"></i>
                Daftar Periksa

            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="table w-full">

                {{-- TABLE HEADER --}}
                <thead class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">

                    <tr>

                        <th class="px-4 py-4">No</th>
                        <th class="px-4 py-4">Tanggal Daftar</th>
                        <th class="px-4 py-4">Poli</th>
                        <th class="px-4 py-4">Dokter</th>
                        <th class="px-4 py-4">Jadwal Periksa</th>
                        <th class="px-4 py-4 text-center">No. Antrian</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4 text-center">Aksi</th>

                    </tr>

                </thead>


                {{-- TABLE BODY --}}
                <tbody class="text-sm text-slate-700">

                    @forelse ($riwayats as $riwayat)

                        @php

                            $jadwal = $riwayat->jadwalPeriksa;

                            $dokter = $jadwal?->dokter;

                            $poli = $dokter?->poli;

                            $sudahDiperiksa = $riwayat->periksas->isNotEmpty();

                            $tanggalPeriksa = $riwayat->tanggal_periksa
                                ? \Carbon\Carbon::parse($riwayat->tanggal_periksa)
                                    ->locale('id')
                                    ->translatedFormat('l, d F Y')
                                : null;

                        @endphp


                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">

                            {{-- NOMOR --}}
                            <td class="px-4 py-4">

                                {{ $loop->iteration }}

                            </td>


                            {{-- TANGGAL PENDAFTARAN --}}
                            <td class="px-4 py-4 whitespace-nowrap">

                                <div class="font-semibold text-slate-700">

                                    {{ $riwayat->created_at?->format('d-m-Y') ?? '-' }}

                                </div>

                            </td>


                            {{-- NAMA POLI --}}
                            <td class="px-4 py-4">

                                <span class="inline-block bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap">

                                    {{ $poli?->nama_poli ?? '-' }}

                                </span>

                            </td>


                            {{-- NAMA DOKTER --}}
                            <td class="px-4 py-4">

                                <div class="flex items-center gap-2">

                                    <i class="fas fa-user-doctor text-indigo-500"></i>

                                    <span class="font-semibold text-slate-700">

                                        {{ $dokter?->nama ?? '-' }}

                                    </span>

                                </div>

                            </td>


                            {{-- JADWAL PEMERIKSAAN --}}
                            <td class="px-4 py-4 whitespace-nowrap">

                                @if ($tanggalPeriksa)

                                    {{-- Data baru dengan tanggal pemeriksaan --}}
                                    <div class="font-semibold text-slate-800">

                                        <i class="fas fa-calendar-days text-indigo-500 mr-1"></i>

                                        {{ $tanggalPeriksa }}

                                    </div>

                                @else

                                    {{-- Data lama sebelum migration --}}
                                    <div class="font-semibold text-slate-800">

                                        <i class="fas fa-calendar-days text-indigo-500 mr-1"></i>

                                        {{ $jadwal?->hari ?? '-' }}

                                    </div>

                                    <p class="text-xs text-slate-400 mt-1">
                                        Tanggal belum tercatat
                                    </p>

                                @endif


                                {{-- JAM PEMERIKSAAN --}}
                                <div class="text-xs text-slate-500 mt-2">

                                    <i class="fas fa-clock text-indigo-500 mr-1"></i>

                                    @if ($jadwal?->jam_mulai && $jadwal?->jam_selesai)

                                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H.i') }}
                                        -
                                        {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H.i') }}
                                        WIB

                                    @else

                                        -

                                    @endif

                                </div>

                            </td>


                            {{-- NOMOR ANTRIAN --}}
                            <td class="px-4 py-4 text-center">

                                <span class="inline-block bg-indigo-100 text-indigo-700 px-4 py-2 rounded-lg font-bold">

                                    {{ str_pad($riwayat->no_antrian, 3, '0', STR_PAD_LEFT) }}

                                </span>

                            </td>


                            {{-- STATUS PEMERIKSAAN --}}
                            <td class="px-4 py-4">

                                @if ($sudahDiperiksa)

                                    <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap">

                                        <i class="fas fa-circle-check"></i>
                                        Sudah Diperiksa

                                    </span>

                                @elseif ($riwayat->status_antrian === 'dipanggil')

                                    <span class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap">

                                        <i class="fas fa-bullhorn"></i>
                                        Dipanggil

                                    </span>

                                @elseif ($riwayat->status_antrian === 'diperiksa')

                                    <span class="inline-flex items-center gap-2 bg-purple-100 text-purple-700 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap">

                                        <i class="fas fa-stethoscope"></i>
                                        Sedang Diperiksa

                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-2 bg-amber-100 text-amber-700 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap">

                                        <i class="fas fa-clock"></i>
                                        Belum Diperiksa

                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}
                            <td class="px-4 py-4 text-center">

                                @if ($sudahDiperiksa)

                                    <a href="{{ route('pasien.riwayat.show', $riwayat->id) }}"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg transition">

                                        <i class="fas fa-eye"></i>
                                        Detail

                                    </a>

                                @elseif ($riwayat->status_antrian === 'dipanggil')

                                    <span class="text-xs font-semibold text-blue-600">

                                        Giliran Anda

                                    </span>

                                @elseif ($riwayat->status_antrian === 'diperiksa')

                                    <span class="text-xs font-semibold text-purple-600">

                                        Dalam Pemeriksaan

                                    </span>

                                @else

                                    <span class="text-xs text-slate-400 font-semibold">

                                        Menunggu

                                    </span>

                                @endif

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="8" class="text-center py-16">

                                <i class="fas fa-file-medical text-5xl text-indigo-300 mb-4 block"></i>

                                <h3 class="font-semibold text-slate-600">
                                    Belum ada riwayat pendaftaran
                                </h3>

                                <p class="text-sm text-slate-400 mt-2">
                                    Silakan melakukan pendaftaran pemeriksaan terlebih dahulu.
                                </p>

                                <a href="{{ route('pasien.daftar') }}"
                                    class="btn btn-primary btn-sm mt-5">

                                    <i class="fas fa-plus"></i>
                                    Daftar Pemeriksaan

                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- ================= INFORMASI STATUS ================= --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mt-6">

        <h2 class="text-lg font-bold text-slate-800 mb-5">

            <i class="fas fa-circle-info text-indigo-600 mr-2"></i>
            Keterangan Status Pemeriksaan

        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-amber-50 rounded-xl p-4">

                <h3 class="font-semibold text-amber-700 text-sm">

                    <i class="fas fa-clock mr-2"></i>
                    Belum Diperiksa

                </h3>

                <p class="text-xs text-amber-600 mt-2">
                    Menunggu giliran pemeriksaan dokter.
                </p>

            </div>


            <div class="bg-blue-50 rounded-xl p-4">

                <h3 class="font-semibold text-blue-700 text-sm">

                    <i class="fas fa-bullhorn mr-2"></i>
                    Dipanggil

                </h3>

                <p class="text-xs text-blue-600 mt-2">
                    Pasien dipanggil menuju ruang pemeriksaan.
                </p>

            </div>


            <div class="bg-purple-50 rounded-xl p-4">

                <h3 class="font-semibold text-purple-700 text-sm">

                    <i class="fas fa-stethoscope mr-2"></i>
                    Sedang Diperiksa

                </h3>

                <p class="text-xs text-purple-600 mt-2">
                    Pemeriksaan sedang berlangsung.
                </p>

            </div>


            <div class="bg-green-50 rounded-xl p-4">

                <h3 class="font-semibold text-green-700 text-sm">

                    <i class="fas fa-circle-check mr-2"></i>
                    Sudah Diperiksa

                </h3>

                <p class="text-xs text-green-600 mt-2">
                    Pemeriksaan selesai dan hasil dapat dilihat.
                </p>

            </div>

        </div>

    </div>

</x-layouts.app>