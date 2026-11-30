<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WaService
{
    public function kirimPesan(string $noHp, string $pesan): bool
    {
        $url   = config('services.wa.url', 'https://api.fonnte.com/send');
        $token = config('services.wa.token');

        if (!$url || !$token) {
            Log::warning('WA_API_URL atau WA_API_TOKEN belum diatur.');
            return false;
        }

        $nomor = preg_replace('/[^0-9]/', '', $noHp);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        if (empty($nomor)) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->asForm()->post($url, [
                'target'  => $nomor,
                'message' => $pesan,
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim pesan WA: ' . $e->getMessage());
            return false;
        }
    }

    // Alias jika sebelumnya ada bagian kode yang memanggil ->kirim(...)
    public function kirim(string $noHp, string $pesan): bool
    {
        return $this->kirimPesan($noHp, $pesan);
    }

    public function kirimKeAdmin(string $pesan): bool
    {
        $target = config('services.wa.admin_target');

        return $target ? $this->kirimPesan($target, $pesan) : false;
    }
}