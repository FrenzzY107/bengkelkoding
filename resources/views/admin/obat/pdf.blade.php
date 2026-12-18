<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Obat</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #263783;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #263783;
            margin: 0;
            font-size: 24px;
        }

        .header h2 {
            margin: 8px 0;
            font-size: 18px;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #cccccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #263783;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f3f4f6;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .stok-habis {
            color: #dc2626;
            font-weight: bold;
        }

        .stok-tersedia {
            color: #15803d;
        }

        .footer {
            margin-top: 25px;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>POLIKLINIK</h1>
        <h2>Laporan Data Obat</h2>
        <p>Sistem Informasi Manajemen Poliklinik</p>
    </div>

    <div class="info">

        <p>
            Tanggal Cetak:
            {{ now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB
        </p>

        <p>Total Jenis Obat: {{ $obats->count() }}</p>

        <p>Total Stok Obat: {{ $obats->sum('stok') }}</p>

    </div>

    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th>Harga</th>
                <th class="center">Stok</th>
                <th class="center">Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($obats as $obat)

                <tr>
                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>{{ $obat->nama_obat }}</td>

                    <td>{{ $obat->kemasan ?? '-' }}</td>

                    <td class="right">
                        Rp {{ number_format($obat->harga, 0, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ $obat->stok }}
                    </td>

                    <td class="center">

                        @if ($obat->stok <= 0)
                            <span class="stok-habis">
                                Habis
                            </span>
                        @else
                            <span class="stok-tersedia">
                                Tersedia
                            </span>
                        @endif

                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" class="center">
                        Belum ada data obat.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dicetak secara otomatis melalui
        Sistem Informasi Poliklinik.
    </div>

</body>

</html>