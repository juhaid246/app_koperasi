<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use App\Services\WaService;

class LaporanController extends Controller
{
    public function pinjaman(Request $request)
    {
        $query = Pinjaman::with('anggota');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->tanggal_akhir
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pinjamans = $query->latest()->paginate(15)->withQueryString();

        return view('laporan.pinjaman', compact('pinjamans'));
    }

    public function simpanan(Request $request)
{
    $query = Simpanan::with('anggota');

    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('tanggal_simpan', '>=', $request->tanggal_mulai);
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('tanggal_simpan', '<=', $request->tanggal_akhir);
    }

    if ($request->filled('jenis')) {
        $query->where('jenis_simpanan', $request->jenis);
    }

    $rekap = (object) [
        'jumlah_transaksi'    => (clone $query)->count(),
        'total_simpanan'      => (clone $query)->sum('jumlah_simpanan'),
        'total_terverifikasi' => (clone $query)->sum('jumlah_simpanan'),
    ];

    $data = $query->latest()->paginate(15)->withQueryString();

    return view('laporan.simpanan', compact('data', 'rekap'));
}

    public function angsuran(Request $request)
{
    $query = Angsuran::with('pinjaman.anggota');

    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('jatuh_tempo', '>=', $request->tanggal_mulai);
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('jatuh_tempo', '<=', $request->tanggal_akhir);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $rekap = (object) [
        'jumlah_transaksi' => (clone $query)->count(),
        'total_tagihan'    => (clone $query)->sum('total_tagihan'),
        'total_bayar'      => (clone $query)->sum('total_dibayar'),
    ];

    $data = $query->latest()->paginate(10);

    return view('laporan.angsuran', compact('data', 'rekap'));
}
public function simpananExcel(Request $request)
{
    $query = Simpanan::with('anggota');

    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('tanggal_simpan', '>=', $request->tanggal_mulai);
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('tanggal_simpan', '<=', $request->tanggal_akhir);
    }

    if ($request->filled('jenis')) {
        $query->where('jenis_simpanan', $request->jenis);
    }

    $rows = $query->latest()->get();
    $filename = 'laporan-simpanan-' . now()->format('Y-m-d') . '.csv';

    $headers = [
        'Content-Type'        => 'text/csv; charset=UTF-8',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
    ];

    return response()->stream(function () use ($rows) {
        $handle = fopen('php://output', 'w');

        // UTF-8 BOM agar karakter dan angka di Excel tidak berantakan
        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($handle, [
            'No',
            'Tanggal Simpan',
            'No Anggota',
            'Nama Anggota',
            'Jenis Simpanan',
            'Jumlah Simpanan',
        ]);

        foreach ($rows as $index => $item) {
            fputcsv($handle, [
                $index + 1,
                $item->tanggal_simpan ?? '-',
                $item->anggota->no_anggota ?? '-',
                $item->anggota->nama ?? '-',
                ucfirst($item->jenis_simpanan ?? '-'),
                $item->jumlah_simpanan ?? 0,
            ]);
        }

        fclose($handle);
    }, 200, $headers);
}
public function simpananPdf(Request $request)
{
    $query = Simpanan::with('anggota');

    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('tanggal_simpan', '>=', $request->tanggal_mulai);
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('tanggal_simpan', '<=', $request->tanggal_akhir);
    }

    if ($request->filled('jenis')) {
        $query->where('jenis_simpanan', $request->jenis);
    }

    $rekap = (object) [
        'jumlah_transaksi' => (clone $query)->count(),
        'total_simpanan'   => (clone $query)->sum('jumlah_simpanan'),
    ];

    $data = $query->latest()->get();

    return view('laporan.simpanan-pdf', compact('data', 'rekap'));
}
public function kirimWaAngsuran(Request $request, WaService $waService)
{
    $query = Angsuran::with('pinjaman.anggota');

    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('jatuh_tempo', '>=', $request->tanggal_mulai);
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('jatuh_tempo', '<=', $request->tanggal_akhir);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $jumlahAngsuran = (clone $query)->count();
    $totalTagihan   = (clone $query)->sum('total_tagihan');
    $totalDibayar   = (clone $query)->sum('total_dibayar');

    $pesan = "*Rekap Laporan Angsuran - KoperasiKu*\n"
           . "Periode: " . ($request->tanggal_mulai ?: 'Semua') . " s/d " . ($request->tanggal_akhir ?: 'Semua') . "\n"
           . "Status: " . ($request->status ? ucfirst(str_replace('_', ' ', $request->status)) : 'Semua') . "\n"
           . "- Jumlah Angsuran: {$jumlahAngsuran}\n"
           . "- Total Tagihan: Rp " . number_format($totalTagihan, 0, ',', '.') . "\n"
           . "- Total Pembayaran: Rp " . number_format($totalDibayar, 0, ',', '.');

    $targetWa = config('services.wa.admin_target') ?? '085768557701';

    if ($waService->kirimPesan($targetWa, $pesan)) {
        return back()->with('success', 'Rekap laporan angsuran berhasil dikirim ke WhatsApp.');
    }

    return back()->with('error', 'Gagal mengirim pesan WhatsApp. Periksa konfigurasi WA dan log Laravel.');
}
}