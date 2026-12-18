<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pasien</title>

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
        <h2>Laporan Data Pasien</h2>
        <p>Sistem Informasi Manajemen Poliklinik</p>
    </div>

    <div class="info">
        <p>
            Tanggal Cetak:
            {{ now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB
        </p>

        <p>Total Pasien: {{ $pasiens->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>No. Rekam Medis</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>Email</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pasiens as $pasien)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $pasien->no_rm ?? '-' }}</td>
                    <td>{{ $pasien->nama }}</td>
                    <td>{{ $pasien->alamat ?? '-' }}</td>
                    <td>{{ $pasien->email }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">
                        Belum ada data pasien.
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