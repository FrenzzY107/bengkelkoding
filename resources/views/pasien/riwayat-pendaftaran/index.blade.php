<x-layouts.app title="Riwayat Pendaftaran">

    <div class="px-4 py-4">

        <div class="card bg-base-100 shadow">
            <div class="card-body">

                <h2 class="text-2xl font-bold mb-2">
                    Riwayat Pendaftaran Poli
                </h2>

                <p class="text-gray-500 mb-4">
                    Daftar riwayat pendaftaran dan pemeriksaan Anda.
                </p>

                <div class="overflow-x-auto">

                    <table class="table table-zebra w-full">

                        <thead class="bg-base-200">
                            <tr>
                                <th>No</th>
                                <th>Tanggal Daftar</th>
                                <th>Poli</th>
                                <th>Dokter</th>
                                <th>Jadwal Periksa</th>
                                <th>No. Antrean</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($riwayats as $riwayat)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $riwayat->created_at?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $riwayat->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}
                                </td>

                                <td>
                                    {{ $riwayat->jadwalPeriksa?->dokter?->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $riwayat->jadwalPeriksa?->hari ?? '-' }}

                                    <div class="text-sm text-gray-500">
                                        {{ $riwayat->jadwalPeriksa?->jam_mulai }}
                                        -
                                        {{ $riwayat->jadwalPeriksa?->jam_selesai }}
                                    </div>
                                </td>

                                <td>
                                    {{ $riwayat->no_antrian }}
                                </td>

                                <td>
                                    @if ($riwayat->periksas->isNotEmpty())

                                        <span class="badge badge-success">
                                            Sudah Diperiksa
                                        </span>

                                    @else

                                        <span class="badge badge-warning">
                                            Belum Diperiksa
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    @if ($riwayat->periksas->isNotEmpty())

                                        <a href="{{ route('pasien.riwayat.show', $riwayat->id) }}"
                                            class="btn btn-sm btn-primary">
                                            Detail
                                        </a>

                                    @else

                                        <span class="text-gray-400">
                                            Menunggu
                                        </span>

                                    @endif
                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="8" class="text-center py-8">
                                    Belum ada riwayat pendaftaran.
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>

</x-layouts.app>