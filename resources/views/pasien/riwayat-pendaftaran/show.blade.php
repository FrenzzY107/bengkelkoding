<x-layouts.app title="Detail Pemeriksaan">

    <div class="px-4 py-4">

        <div class="card bg-base-100 shadow">
            <div class="card-body">

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-2xl font-bold">
                        Detail Pemeriksaan
                    </h2>

                    <a href="{{ route('pasien.riwayat.index') }}"
                        class="btn btn-outline btn-sm">
                        Kembali
                    </a>
                </div>

                {{-- INFORMASI PENDAFTARAN --}}
                <h3 class="text-lg font-bold mb-3">
                    Informasi Pendaftaran
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

                    <div>
                        <p class="text-gray-500">Nama Pasien</p>
                        <p class="font-semibold">
                            {{ auth()->user()->nama ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nomor Rekam Medis</p>
                        <p class="font-semibold">
                            {{ auth()->user()->no_rm ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Poli</p>
                        <p class="font-semibold">
                            {{ $riwayat->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Dokter</p>
                        <p class="font-semibold">
                            {{ $riwayat->jadwalPeriksa?->dokter?->nama ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nomor Antrean</p>
                        <p class="font-semibold">
                            {{ $riwayat->no_antrian }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tanggal Pendaftaran</p>
                        <p class="font-semibold">
                            {{ $riwayat->created_at?->format('d-m-Y') ?? '-' }}
                        </p>
                    </div>

                </div>

                <div class="mb-4">
                    <p class="text-gray-500">Keluhan Pasien</p>
                    <p class="font-semibold">
                        {{ $riwayat->keluhan ?? '-' }}
                    </p>
                </div>

                <div class="divider"></div>

                {{-- HASIL PEMERIKSAAN --}}
                @forelse ($riwayat->periksas as $periksa)

                    <h3 class="text-lg font-bold mb-3">
                        Hasil Pemeriksaan
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">

                        <div>
                            <p class="text-gray-500">
                                Tanggal Pemeriksaan
                            </p>

                            <p class="font-semibold">
                                {{ $periksa->tgl_periksa }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 mb-1">Status</p>

                            <span class="badge badge-success">
                                Sudah Diperiksa
                            </span>
                        </div>

                    </div>

                    <div class="bg-base-200 rounded-lg p-4 mb-6">
                        <p class="font-bold mb-2">Catatan Dokter</p>

                        <p class="whitespace-pre-line">{{ $periksa->catatan ?? '-' }}</p>
                    </div>

                    {{-- RESEP OBAT --}}
                    <h3 class="text-lg font-bold mb-3">
                        Resep Obat
                    </h3>

                    <div class="overflow-x-auto">

                        <table class="table table-zebra w-full">

                            <thead class="bg-base-200">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Obat</th>
                                    <th>Kemasan</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($periksa->detailPeriksas as $detail)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $detail->obat?->nama_obat ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $detail->obat?->kemasan ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $detail->jumlah ?? 1 }}
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="text-center">
                                            Tidak ada resep obat.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- TOTAL BIAYA --}}
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-5 mt-6 mb-4">

                        <div class="flex justify-between items-center">
                            <span class="font-bold text-blue-800">
                                Total Biaya Pemeriksaan
                            </span>

                            <span class="text-xl font-bold text-blue-700">
                                Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
                            </span>
                        </div>

                    </div>

                    <div class="divider"></div>

                @empty

                    <div class="alert alert-warning">
                        Pasien belum diperiksa oleh dokter.
                    </div>

                @endforelse

            </div>
        </div>

    </div>

</x-layouts.app>