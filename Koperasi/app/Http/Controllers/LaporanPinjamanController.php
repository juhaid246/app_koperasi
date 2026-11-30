<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use Illuminate\Http\Request;
use App\Services\WaService;

class LaporanPinjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pinjaman::with('anggota');

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pinjaman = $query->orderBy('created_at', 'desc')->get();

        $totalPengajuan = $pinjaman->sum('jumlah_pengajuan');
        $totalDisetujui = $pinjaman->sum('jumlah_disetujui');

        $daftarStatus = Pinjaman::select('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');

        return view('pinjaman.laporan', compact(
            'pinjaman',
            'totalPengajuan',
            'totalDisetujui',
            'daftarStatus'
        ));
    }
}