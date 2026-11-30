<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pinjaman Koperasi</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #444;
            padding: 6px;
        }

        th {
            background: #ddd;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <h2>KOPERASIKU</h2>
    <p>LAPORAN PINJAMAN ANGGOTA</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Pengajuan</th>
                <th>No Anggota</th>
                <th>Nama Anggota</th>
                <th>Jumlah Pengajuan</th>
                <th>Jumlah Disetujui</th>
                <th>Bunga (%)</th>
                <th>Tenor (Bulan)</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->created_at?->format('d-m-Y') }}</td>
                    <td>{{ $item->anggota->no_anggota ?? '-' }}</td>
                    <td>{{ $item->anggota->nama ?? '-' }}</td>
                    <td class="text-right">
                        Rp {{ number_format($item->jumlah_pengajuan, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($item->jumlah_disetujui ?? 0, 0, ',', '.') }}
                    </td>
                    <td>{{ $item->bunga_persen }}</td>
                    <td>{{ $item->tenor_bulan }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="text-align:right; margin-top:30px;">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </p>
</body>
</html>