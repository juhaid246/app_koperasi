@extends('layouts.app')

@section('title', 'Laporan Angsuran')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-chart-bar mr-2"></i>
            Laporan Angsuran
        </h3>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- FILTER --}}
        <form method="GET" action="{{ route('laporan.angsuran') }}">
            <div class="row">
                <div class="col-md-4">
                    <label>Tanggal Mulai</label>
                    <input type="date"
                           name="tanggal_mulai"
                           class="form-control"
                           value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="col-md-4">
                    <label>Tanggal Akhir</label>
                    <input type="date"
                           name="tanggal_akhir"
                           class="form-control"
                           value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="col-md-4">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="belum_bayar" @selected(request('status') == 'belum_bayar')>Belum Bayar</option>
                        <option value="lunas" @selected(request('status') == 'lunas')>Lunas</option>
                        <option value="terlambat" @selected(request('status') == 'terlambat')>Terlambat</option>
                    </select>
                </div>

                <div class="col-md-12 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>

                    <a href="{{ route('laporan.angsuran') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>

                    <a href="{{ route('laporan.angsuran.pdf', request()->query()) }}"
                       class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>

                    <a href="{{ route('laporan.angsuran.excel', request()->query()) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>

                    <a href="{{ route('laporan.angsuran.wa', request()->query()) }}"
                       class="btn btn-success">
                        <i class="fab fa-whatsapp"></i> Kirim WA
                    </a>
                </div>
            </div>
        </form>

        {{-- REKAP --}}
        <div class="row mt-3">
            <div class="col-md-4">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ number_format($rekap->jumlah_transaksi ?? 0) }}</h3>
                        <p>Jumlah Angsuran</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-check-alt"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>Rp {{ number_format($rekap->total_tagihan ?? 0, 0, ',', '.') }}</h3>
                        <p>Total Tagihan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>Rp {{ number_format($rekap->total_dibayar ?? 0, 0, ',', '.') }}</h3>
                        <p>Total Pembayaran</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="bg-primary">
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
                    @forelse($data as $item)
                        <tr>
                            <td>{{ method_exists($data, 'firstItem') ? $data->firstItem() + $loop->index : $loop->iteration }}</td>
                            <td>{{ $item->paid_at ? \Carbon\Carbon::parse($item->paid_at)->format('Y-m-d') : ($item->jatuh_tempo ?? '-') }}</td>
                            <td>{{ $item->pinjaman->anggota->no_anggota ?? '-' }}</td>
                            <td>{{ $item->pinjaman->anggota->nama ?? '-' }}</td>
                            <td>{{ $item->angsuran_ke ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total_tagihan ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->total_dibayar ?? 0, 0, ',', '.') }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $item->status ?? '-')) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data angsuran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($data, 'links'))
            <div class="mt-3">
                {{ $data->appends(request()->query())->links() }}
            </div>
        @endif

    </div>
</div>
@endsection