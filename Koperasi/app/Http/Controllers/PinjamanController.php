<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Anggota;
use App\Services\WaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\JadwalAngsuranService;
use Illuminate\Validation\ValidationException;

class PinjamanController extends Controller
{
    public function __construct(private WaService $wa)
    {
    }

    public function index(Request $request)
    {
        $query = Pinjaman::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pinjamans = $query->paginate(10)->withQueryString();

        $totalPengajuan = Pinjaman::count();
        $menunggu       = Pinjaman::where('status', 'diajukan')->count();
        $disetujui      = Pinjaman::where('status', 'disetujui')->count();
        $dicairkan      = Pinjaman::where('status', 'dicairkan')->count();

        return view('pinjaman.index', compact(
            'pinjamans',
            'totalPengajuan',
            'menunggu',
            'disetujui',
            'dicairkan'
        ));
    }

    public function create()
    {
        $anggotas = Anggota::orderBy('nama')->get();

        return view('pinjaman.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id'       => ['required', 'exists:anggotas,id'],
            'jumlah_pengajuan' => ['required', 'numeric', 'min:1'],
            'bunga_persen'     => ['required', 'numeric', 'min:0', 'max:100'],
            'tenor_bulan'      => ['required', 'integer', 'min:1', 'max:120'],
            'tujuan'           => ['required', 'string', 'max:2000'],
        ]);

        $validated['status'] = 'diajukan';

        $pinjaman = Pinjaman::create($validated);
        $pinjaman->load('anggota');

        // ===== Notifikasi WA =====
        $anggota = $pinjaman->anggota;
        $jumlah  = $this->rupiah($pinjaman->jumlah_pengajuan);

        $this->wa->kirimKeAdmin(
            "*Pengajuan Pinjaman Baru*\n\n"
            . "Anggota: {$anggota->nama}\n"
            . "Jumlah: {$jumlah}\n"
            . "Tenor: {$pinjaman->tenor_bulan} bulan\n"
            . "Tujuan: {$pinjaman->tujuan}"
        );

        $this->notifAnggota(
            $pinjaman,
            "Pengajuan pinjaman Anda sebesar *{$jumlah}* untuk {$pinjaman->tenor_bulan} bulan telah kami terima dan sedang diproses."
        );

        return redirect()
            ->route('pinjaman.index')
            ->with('success', 'Pengajuan pinjaman berhasil disimpan.');
    }

    public function show(Pinjaman $pinjaman)
    {
        $pinjaman->load(['anggota', 'pengurus']);

        return view('pinjaman.show', compact('pinjaman'));
    }

    public function edit(Pinjaman $pinjaman)
    {
        abort_unless(
            $pinjaman->status === 'diajukan',
            403,
            'Hanya pengajuan yang belum diproses yang dapat diubah.'
        );

        $anggotas = Anggota::orderBy('nama')->get();

        return view('pinjaman.edit', compact('pinjaman', 'anggotas'));
    }

    public function update(Request $request, Pinjaman $pinjaman)
    {
        abort_unless(
            $pinjaman->status === 'diajukan',
            403,
            'Pengajuan yang sudah diproses tidak dapat diubah.'
        );

        $validated = $request->validate([
            'anggota_id'       => 'required|exists:anggotas,id',
            'jumlah_pengajuan' => 'required|numeric|min:1',
            'bunga_persen'     => 'required|numeric|min:0|max:100',
            'tenor_bulan'      => 'required|integer|min:1|max:120',
            'tujuan'           => 'required|string|max:2000',
        ]);

        $pinjaman->update($validated);

        return redirect()
            ->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil diperbarui.');
    }

    public function destroy(Pinjaman $pinjaman)
    {
        abort_unless(
            $pinjaman->status === 'diajukan',
            403,
            'Pinjaman yang sudah diproses tidak dapat dihapus.'
        );

        $pinjaman->delete();

        return back()->with('success', 'Pengajuan pinjaman berhasil dihapus.');
    }

    public function approve(Request $request, Pinjaman $pinjaman)
    {
        $validated = $request->validate([
            'jumlah_disetujui'    => 'required|numeric|min:1',
            'catatan_persetujuan' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($pinjaman, $validated) {
            $data = Pinjaman::whereKey($pinjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'diajukan') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            if ($validated['jumlah_disetujui'] > $data->jumlah_pengajuan) {
                throw ValidationException::withMessages([
                    'jumlah_disetujui' => 'Jumlah yang disetujui tidak boleh melebihi pengajuan.',
                ]);
            }

            $data->update([
                'jumlah_disetujui'    => $validated['jumlah_disetujui'],
                'status'              => 'disetujui',
                'approved_by'         => auth()->id(),
                'approved_at'         => now(),
                'catatan_persetujuan' => $validated['catatan_persetujuan'] ?? null,
            ]);
            
        });

        // ===== Notifikasi WA (setelah transaksi selesai) =====
        $pinjaman->refresh();
        $this->notifAnggota(
            $pinjaman,
            "Pengajuan pinjaman Anda *disetujui* sebesar *" . $this->rupiah($pinjaman->jumlah_disetujui) . "*."
            . ($pinjaman->catatan_persetujuan ? "\n\nCatatan: {$pinjaman->catatan_persetujuan}" : '')
        );

        return back()->with('success', 'Pinjaman berhasil disetujui.');
    }

    public function reject(Request $request, Pinjaman $pinjaman)
    {
        $validated = $request->validate([
            'catatan_persetujuan' => 'required|string|max:2000',
        ]);

        DB::transaction(function () use ($pinjaman, $validated) {
            $data = Pinjaman::whereKey($pinjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'diajukan') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            $data->update([
                'status'              => 'ditolak',
                'approved_by'         => auth()->id(),
                'approved_at'         => now(),
                'catatan_persetujuan' => $validated['catatan_persetujuan'],
            ]);
        });

        // ===== Notifikasi WA =====
        $pinjaman->refresh();
        $this->notifAnggota(
            $pinjaman,
            "Mohon maaf, pengajuan pinjaman Anda belum dapat disetujui.\n\nAlasan: {$pinjaman->catatan_persetujuan}"
        );

        return back()->with('success', 'Pengajuan pinjaman ditolak.');
    }

    public function disburse(Pinjaman $pinjaman)
    {
        DB::transaction(function () use ($pinjaman) {
            $data = Pinjaman::whereKey($pinjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'disetujui') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pinjaman yang disetujui dapat dicairkan.',
                ]);
            }

            $data->update([
                'status'       => 'dicairkan',
                'disbursed_at' => now(),
            ]);
            app(JadwalAngsuranService::class)->buat($data);
        });

        // ===== Notifikasi WA =====
        $pinjaman->refresh();
        $this->notifAnggota(
            $pinjaman,
            "Pinjaman Anda sebesar *" . $this->rupiah($pinjaman->jumlah_disetujui) . "* telah *dicairkan*."
        );

        return back()->with('success', 'Pinjaman berhasil dicairkan.');
    }

    public function markPaid(Pinjaman $pinjaman)
    {
        DB::transaction(function () use ($pinjaman) {
            $data = Pinjaman::whereKey($pinjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'dicairkan') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pinjaman yang sudah dicairkan dapat dilunasi.',
                ]);
            }

            $data->update([
                'status'   => 'lunas',
                'lunas_at' => now(),
            ]);
        });

        // ===== Notifikasi WA =====
        $pinjaman->refresh();
        $this->notifAnggota(
            $pinjaman,
            "Pinjaman Anda telah *LUNAS*. Terima kasih atas kepercayaan Anda."
        );

        return back()->with('success', 'Pinjaman berhasil dilunasi.');
    }

    public function cancel(Pinjaman $pinjaman)
    {
        DB::transaction(function () use ($pinjaman) {
            $data = Pinjaman::whereKey($pinjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($data->status, ['diajukan', 'disetujui'])) {
                throw ValidationException::withMessages([
                    'status' => 'Pinjaman ini tidak dapat dibatalkan.',
                ]);
            }

            $data->update([
                'status' => 'dibatalkan',
            ]);
        });

        // ===== Notifikasi WA =====
        $pinjaman->refresh();
        $this->notifAnggota($pinjaman, "Pinjaman Anda telah *dibatalkan*.");

        return back()->with('success', 'Pinjaman berhasil dibatalkan.');
    }

    // ===== Helper =====

    private function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }

    private function notifAnggota(Pinjaman $pinjaman, string $isi): void
    {
        $pinjaman->loadMissing('anggota');
        $anggota = $pinjaman->anggota;

        if (!$anggota || !$anggota->no_telepon) {
            return;
        }

        $this->wa->kirim(
            $anggota->no_telepon,
            "Halo {$anggota->nama},\n\n{$isi}\n\nTerima kasih,\nKoperasiKu"
        );
    }
}