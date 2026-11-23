@extends('layouts.app')

@section('title', 'Laporan Pinjaman')
@section('page-title', 'Laporan Pinjaman')

@push('styles')
<style>
    @media print {
        .main-sidebar,
        .main-header,
        .main-footer,
        .content-header {
            display: none !important;
        }
        .content-wrapper {
            margin-left: 0 !important;
        }
    }
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-header d-print-none">
        <form method="GET" action="{{ route('laporan.pinjaman') }}" class="form-inline">
            <label class="mr-2">Dari</label>
            <input type="date" name="dari" value="{{ request('dari') }}" class="form-control mr-3">

            <label class="mr-2">Sampai</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control mr-3">

            <select name="status" class="form-control mr-3">
                <option value="">Semua Status</option>
                @foreach($daftarStatus as $s)
                    <option value="{{ $s }}" @selected(request('status') == $s)>
                        {{ ucfirst($s) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary mr-2">
                <i class="fas fa-search mr-1"></i> Tampilkan
            </button>
            <button type="button" onclick="window.print()" class="btn btn-secondary">
                <i class="fas fa-print mr-1"></i> Cetak
            </button>
        </form>
    </div>

    <div class="card-body">
        <h4 class="text-center mb-1">Laporan Pinjaman Koperasi</h4>
        @if(request('dari') || request('sampai'))
            <p class="text-center">
                Periode: {{ request('dari') ?? '-' }} s/d {{ request('sampai') ?? '-' }}
            </p>
        @endif

        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tgl Pengajuan</th>
                    <th>Anggota</th>
                    <th>Tujuan</th>
                    <th class="text-right">Diajukan</th>
                    <th class="text-right">Disetujui</th>
                    <th class="text-center">Bunga</th>
                    <th class="text-center">Tenor</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pinjaman as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td>{{ $p->anggota->nama ?? '-' }}</td>
                    <td>{{ $p->tujuan }}</td>
                    <td class="text-right">Rp {{ number_format($p->jumlah_pengajuan, 0, ',', '.') }}</td>
                    <td class="text-right">
                        {{ $p->jumlah_disetujui ? 'Rp ' . number_format($p->jumlah_disetujui, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-center">{{ $p->bunga_persen }}%</td>
                    <td class="text-center">{{ $p->tenor_bulan }} bln</td>
                    <td>{{ ucfirst($p->status) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-right">Total</th>
                    <th class="text-right">Rp {{ number_format($totalPengajuan, 0, ',', '.') }}</th>
                    <th class="text-right">Rp {{ number_format($totalDisetujui, 0, ',', '.') }}</th>
                    <th colspan="3"></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection