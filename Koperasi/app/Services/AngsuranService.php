<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Services\AngsuranService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PinjamanController extends Controller
{
    public function disburse(Pinjaman $pinjaman, AngsuranService $angsuranService)
    {
        DB::transaction(function () use ($pinjaman, $angsuranService) {
            $data = Pinjaman::whereKey($pinjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'disetujui') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pinjaman disetujui yang dapat dicairkan.',
                ]);
            }

            $angsuranService->generate($data);

            $data->update([
                'status'       => 'dicairkan',
                'disbursed_at' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Pinjaman berhasil dicairkan dan jadwal angsuran dibuat.'
        );
    }
}