
<x-layouts.app title="Detail Riwayat Pasien">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('riwayat-pasien.index') }}"
            class="inline-flex items-center justify-center w-9 h-9
                   rounded-lg bg-slate-100 text-slate-500
                   hover:bg-slate-200 transition">

            <i class="fas fa-arrow-left text-sm"></i>
        </a>

        <h2 class="text-2xl font-bold text-slate-800">
            Detail Riwayat
        </h2>
    </div>

    {{-- Rincian biaya berdasarkan transaksi tersimpan --}}
    @php
        $biayaJasa = 150000;
        $totalObat = $periksa->biaya_periksa - $biayaJasa;
    @endphp

    <div class="w-full flex flex-col gap-5">

        {{-- Informasi Pasien --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">
                        Informasi Pasien
                    </h3>
                </div>

                <div class="px-6 py-5 flex flex-col gap-3 text-sm">

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">
                            Nama Pasien
                        </span>

                        <span class="text-slate-800 font-semibold">
                            {{ $periksa->daftarPoli->pasien->nama }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">
                            No. Antrian
                        </span>

                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli->no_antrian }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">
                            Keluhan
                        </span>

                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli->keluhan }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">
                            Poli
                        </span>

                        <span class="text-slate-800">
                            {{ optional($periksa->daftarPoli->jadwalPeriksa->dokter->poli)->nama_poli }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">
                            Dokter
                        </span>

                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli->jadwalPeriksa->dokter->nama }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">
                            Tanggal Periksa
                        </span>

                        <span class="text-slate-800">
                            {{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}
                        </span>
                    </div>

                </div>
            </div>
        </div>

        {{-- Catatan Dokter --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">
                        Catatan Dokter
                    </h3>
                </div>

                <div class="px-6 py-5 text-sm text-slate-600">
                    {{ $periksa->catatan ?: 'Tidak ada catatan' }}
                </div>

            </div>
        </div>

        {{-- Obat yang Diresepkan --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">
                        Obat yang Diresepkan
                    </h3>
                </div>

                <div class="overflow-x-auto">

                    @if ($periksa->detailPeriksas && $periksa->detailPeriksas->count() > 0)

                        <table class="table table-zebra w-full">

                            <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">#</th>
                                    <th class="px-6 py-4">Nama Obat</th>
                                    <th class="px-6 py-4">Jumlah</th>
                                    <th class="px-6 py-4">Harga Satuan</th>
                                    <th class="px-6 py-4">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($periksa->detailPeriksas as $index => $detail)

                                    @php
                                        $jumlah = $detail->jumlah ?? 1;
                                        $harga = $detail->obat?->harga;
                                        $subtotal = $harga !== null
                                            ? $harga * $jumlah
                                            : null;
                                    @endphp

                                    <tr class="hover:bg-slate-50 transition">

                                        <td class="px-6 py-4 text-slate-500">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-6 py-4 font-semibold text-slate-800">
                                            {{ $detail->obat?->nama_obat ?? 'Obat tidak tersedia' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-medium">
                                                {{ $jumlah }} unit
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-slate-500">
                                            {{ $harga !== null ? 'Rp ' . number_format($harga, 0, ',', '.') : '-' }}
                                        </td>

                                        <td class="px-6 py-4 font-semibold text-green-600">
                                            {{ $subtotal !== null ? 'Rp ' . number_format($subtotal, 0, ',', '.') : '-' }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                        <div class="px-6 py-3 text-xs text-slate-500 border-t border-slate-200">
                            Harga satuan dan subtotal menggunakan harga obat saat ini.
                            Total biaya periksa mengikuti transaksi yang tersimpan.
                        </div>

                    @else

                        <div class="px-6 py-5 text-sm text-slate-400">
                            Tidak ada obat yang diresepkan
                        </div>

                    @endif

                </div>
            </div>
        </div>

        {{-- Rincian Biaya Pemeriksaan --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">
                        Rincian Biaya Pemeriksaan
                    </h3>
                </div>

                <div class="px-6 py-5 flex flex-col gap-4">

                    {{-- Total Biaya Obat --}}
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600 font-medium">
                            Total Biaya Obat
                        </span>

                        <span class="font-semibold text-slate-800">
                            Rp {{ number_format($totalObat, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Biaya Jasa Dokter --}}
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600 font-medium">
                            Biaya Pemeriksaan Dokter
                        </span>

                        <span class="font-semibold text-slate-800">
                            Rp {{ number_format($biayaJasa, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="border-t border-slate-200"></div>

                    {{-- Total Biaya Periksa --}}
                    <div class="flex items-center justify-between bg-blue-50 rounded-xl px-5 py-4">

                        <span class="font-bold text-slate-700">
                            Total Biaya Periksa
                        </span>

                        <span class="text-2xl font-bold text-[#2d4499]">
                            Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
                        </span>

                    </div>

                </div>
            </div>
        </div>

    </div>

</x-layouts.app>
