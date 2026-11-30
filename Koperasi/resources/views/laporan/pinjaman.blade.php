@extends('layouts.app')

@section('title', 'Laporan Pinjaman')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-chart-bar mr-2"></i>
            Laporan Pinjaman
        </h3>
    </div>

    <div class="card-body">
        <form method="GET" class="row mb-3">
            <div class="col-md-3">
                <label>Tanggal Mulai</label>
                <input type="date"
                       name="tanggal_mulai"
                       class="form-control"
                       value="{{ request('tanggal_mulai') }}">
            </div>

            <div class="col-md-3">
                <label>Tanggal Akhir</label>
                <input type="date"
                       name="tanggal_akhir"
                       class="form-control"
                       value="{{ request('tanggal_akhir') }}">
            </div>

            <div class="col-md-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="diajukan" @selected(request('status') == 'diajukan')>Diajukan</option>
                    <option value="disetujui" @selected(request('status') == 'disetujui')>Disetujui</option>
                    <option value="ditolak" @selected(request('status') == 'ditolak')>Ditolak</option>
                    <option value="dicairkan" @selected(request('status') == 'dicairkan')>Dicairkan</option>
                    <option value="lunas" @selected(request('status') == 'lunas')>Lunas</option>
                </select>
            </div>

            <div class="col-md-3 mt-4">
                <button class="btn btn-primary">
                    <i class="fas fa-search"></i> Tampilkan
                </button>

                <a href="{{ route('laporan.pinjaman') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="bg-primary">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Anggota</th>
                        <th>Jumlah Pengajuan</th>
                        <th>Jumlah Disetujui</th>
                        <th>Tenor</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pinjamans as $pinjaman)
                        <tr>
                            <td>{{ $pinjamans->firstItem() + $loop->index }}</td>
                            <td>{{ $pinjaman->created_at?->format('d-m-Y') }}</td>
                            <td>{{ $pinjaman->anggota->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($pinjaman->jumlah_pengajuan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($pinjaman->jumlah_disetujui ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $pinjaman->tenor_bulan }} bulan</td>
                            <td>{{ ucfirst($pinjaman->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Data pinjaman tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pinjamans->links() }}
    </div>
</div>
@endsection