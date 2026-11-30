<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Simpanan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; margin: 24px; }
        h2 { margin-bottom: 4px; }
        .meta { margin-bottom: 14px; color: #555; }
        .rekap { margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; }
        th { background: #f0f0f0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 12px;">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="{{ route('laporan.simpanan', request()->query()) }}">Kembali</a>
    </div>

    <h2>Laporan Simpanan</h2>
    <div class="meta">Dicetak pada: {{ now()->format('Y-m-d H:i') }}</div>

    <div class="rekap">
        <strong>Jumlah Transaksi:</strong> {{ number_format($rekap->jumlah_transaksi ?? 0) }} |
        <strong>Total Simpanan:</strong> Rp {{ number_format($rekap->total_simpanan ?? 0, 0, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Simpan</th>
                <th>No Anggota</th>
                <th>Nama Anggota</th>
                <th>Jenis Simpanan</th>
                <th class="text-right">Jumlah Simpanan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_simpan ?? '-' }}</td>
                    <td>{{ $item->anggota->no_anggota ?? '-' }}</td>
                    <td>{{ $item->anggota->nama ?? '-' }}</td>
                    <td>{{ ucfirst($item->jenis_simpanan ?? '-') }}</td>
                    <td class="text-right">Rp {{ number_format($item->jumlah_simpanan ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data simpanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>