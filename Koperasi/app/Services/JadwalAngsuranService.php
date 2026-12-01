<?php

namespace App\Services;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Support\Carbon;

class JadwalAngsuranService
{
    /**
     * Buat jadwal angsuran untuk satu pinjaman.
     * Mengembalikan jumlah baris yang dibuat (0 jika jadwal sudah ada).
     */
    public function buat(Pinjaman $pinjaman): int
    {
        if (Angsuran::where('pinjaman_id', $pinjaman->id)->exists()) {
            return 0;
        }

        $mulai = Carbon::parse($pinjaman->disbursed_at ?? now());
        $tenor = (int) $pinjaman->tenor_bulan;

        // Hitung dalam sen supaya tidak ada selisih pembulatan
        $pokokTotal = (int) round((float) $pinjaman->jumlah_disetujui * 100);

        // Bunga flat per tahun: pokok x persen x (tenor / 12)
        $bungaTotal = (int) round(
            $pokokTotal * ((float) $pinjaman->bunga_persen / 100) * ($tenor / 12)
        );

        $pokokPerBulan = intdiv($pokokTotal, $tenor);
        $bungaPerBulan = intdiv($bungaTotal, $tenor);

        $now  = now();
        $rows = [];

        for ($i = 1; $i <= $tenor; $i++) {
            $terakhir = $i === $tenor;

            // Angsuran terakhir menyerap sisa pembulatan
            $pokok = $terakhir ? $pokokTotal - $pokokPerBulan * ($tenor - 1) : $pokokPerBulan;
            $bunga = $terakhir ? $bungaTotal - $bungaPerBulan * ($tenor - 1) : $bungaPerBulan;

            $rows[] = [
                'pinjaman_id'   => $pinjaman->id,
                'angsuran_ke'   => $i,
                'jatuh_tempo'   => $mulai->copy()->addMonthsNoOverflow($i)->toDateString(),
                'pokok'         => round($pokok / 100, 2),
                'bunga'         => round($bunga / 100, 2),
                'total_tagihan' => round(($pokok + $bunga) / 100, 2),
                'total_dibayar' => 0,
                'status'        => 'belum_bayar',
                'created_at'    => $now,
                'updated_at'    => $now,
            ];
        }

        Angsuran::insert($rows);

        return count($rows);
    }
}