<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Angsuran Koperasi</title>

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
    <p>LAPORAN ANGSURAN ANGGOTA</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Bayar</th>
                <th>No Anggota</th>
                <th>Nama Anggota</th>
                <th>Angsuran Ke</th>
                <th>Jumlah Tagihan</th>
                <th>Jumlah Bayar</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_bayar }}</td>
                    <td>{{ $item->pinjaman->anggota->no_anggota ?? '-' }}</td>
                    <td>{{ $item->pinjaman->anggota->nama ?? '-' }}</td>
                    <td>{{ $item->angsuran_ke }}</td>
                    <td class="text-right">
                        Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($item->jumlah_bayar ?? 0, 0, ',', '.') }}
                    </td>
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