@extends('layouts.app')

@section('title', 'Laporan Simpanan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-chart-bar mr-2"></i>
            Laporan Simpanan
        </h3>
    </div>

    <div class="card-body">

        {{-- FILTER --}}
        <form method="GET" action="{{ route('laporan.simpanan') }}">
            <div class="row">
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
                        <option value="menunggu" @selected(request('status') == 'menunggu')>Menunggu</option>
                        <option value="terverifikasi" @selected(request('status') == 'terverifikasi')>Terverifikasi</option>
                        <option value="ditolak" @selected(request('status') == 'ditolak')>Ditolak</option>
                        <option value="dibatalkan" @selected(request('status') == 'dibatalkan')>Dibatalkan</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Jenis Simpanan</label>
                    <select name="jenis" class="form-control">
                        <option value="">Semua Jenis</option>
                        <option value="pokok" @selected(request('jenis') == 'pokok')>Pokok</option>
                        <option value="wajib" @selected(request('jenis') == 'wajib')>Wajib</option>
                        <option value="sukarela" @selected(request('jenis') == 'sukarela')>Sukarela</option>
                    </select>
                </div>

                <div class="col-md-12 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>

                    <a href="{{ route('laporan.simpanan') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>

                    <a href="{{ route('laporan.simpanan.pdf', request()->query()) }}"
                       class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>

                    <a href="{{ route('laporan.simpanan.excel', request()->query()) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Excel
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
                        <p>Jumlah Transaksi</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>Rp {{ number_format($rekap->total_simpanan ?? 0, 0, ',', '.') }}</h3>
                        <p>Total Simpanan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>Rp {{ number_format($rekap->total_terverifikasi ?? 0, 0, ',', '.') }}</h3>
                        <p>Total Terverifikasi</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive mt-3">
            <table class="table table-bordered table-striped">
                <thead class="bg-primary">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $item)
                        <tr>
                            <td>{{ method_exists($data, 'firstItem') ? $data->firstItem() + $loop->index : $loop->iteration }}</td>
                            <td>{{ $item->tanggal ?? ($item->created_at ? $item->created_at->format('Y-m-d') : '-') }}</td>
                            <td>{{ $item->anggota->no_anggota ?? '-' }}</td>
                            <td>{{ $item->anggota->nama ?? '-' }}</td>
                            <td>{{ ucfirst($item->jenis ?? '-') }}</td>
                            <td>Rp {{ number_format($item->nominal ?? $item->jumlah ?? 0, 0, ',', '.') }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $item->status ?? '-')) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data simpanan.</td>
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