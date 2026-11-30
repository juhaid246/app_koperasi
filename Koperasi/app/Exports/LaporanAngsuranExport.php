<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanAngsuranExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    public function __construct(
        private Collection $data
    ) {}

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Tanggal Bayar',
            'No Anggota',
            'Nama Anggota',
            'Angsuran Ke',
            'Jumlah Tagihan',
            'Jumlah Bayar',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->tanggal_bayar,
            $row->pinjaman->anggota->no_anggota ?? '-',
            $row->pinjaman->anggota->nama ?? '-',
            $row->angsuran_ke,
            $row->jumlah_tagihan,
            $row->jumlah_bayar,
            ucfirst($row->status),
        ];
    }
}