<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PembayaranController extends Controller
{
    // Menampilkan daftar pembayaran dengan filter status dan baris penghuni tanpa pembayaran.
    public function index(Request $request): View
    {
        $status = $this->filterStatus((string) $request->query('status', 'semua'));

        $daftarPembayaran = Pembayaran::query()
            ->with('kamar')
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [StatusPembayaran::MenungguValidasi->value])
            ->latest('created_at')
            ->get();

        $penghuniTanpaPembayaran = Penghuni::query()->doesntHave('pembayaran');
        $totalTanpaPembayaran = (clone $penghuniTanpaPembayaran)->count();

        $daftarPenghuniBelumLunas = collect();

        if (in_array($status, ['semua', 'belum_lunas'], true)) {
            $daftarPenghuniBelumLunas = (clone $penghuniTanpaPembayaran)
                ->with('kamar')
                ->orderBy('nama')
                ->get();
        }

        $jumlah = ['semua' => Pembayaran::count() + $totalTanpaPembayaran];

        foreach (StatusPembayaran::cases() as $case) {
            $jumlah[$case->value] = Pembayaran::where('status', $case)->count();
        }

        $jumlah[StatusPembayaran::BelumLunas->value] += $totalTanpaPembayaran;

        return view('pembayaran.index', compact('daftarPembayaran', 'daftarPenghuniBelumLunas', 'status', 'jumlah'));
    }

    // Menampilkan detail pembayaran beserta filter status asal untuk tombol kembali.
    public function show(Request $request, Pembayaran $pembayaran): View
    {
        $pembayaran->load('kamar');
        $fromStatus = $this->filterStatus((string) $request->query('from_status', 'semua'));

        return view('pembayaran.show', compact('pembayaran', 'fromStatus'));
    }

    // Menghapus pembayaran beserta file bukti bayarnya lalu kembali ke filter asal.
    public function destroy(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $fromStatus = $this->filterStatus((string) $request->input('from_status', 'semua'));

        Storage::disk('local')->delete($pembayaran->bukti_bayar);
        $pembayaran->delete();

        $tujuan = route('pembayaran.index', $fromStatus === 'semua' ? [] : ['status' => $fromStatus]);

        return redirect()
            ->to($tujuan)
            ->with('status', 'Pembayaran berhasil dihapus.');
    }

    // Memvalidasi perubahan status pembayaran dan mengarahkan kembali ke asal aksi.
    public function status(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                StatusPembayaran::Lunas->value,
                StatusPembayaran::BelumLunas->value,
            ])],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status hanya boleh Lunas atau Belum Lunas.',
        ]);

        $statusBaru = StatusPembayaran::from($data['status']);

        $fromStatus = $this->filterStatus((string) $request->input('from_status', 'semua'));

        $pembayaran->update([
            'status' => $statusBaru,
            'divalidasi_pada' => now(),
        ]);

        if ($request->input('from') === 'dashboard') {
            $parameter = [];
            $kamarId = $request->input('dashboard_kamar_id');

            if (is_string($kamarId) && ctype_digit($kamarId)) {
                $parameter['kamar_id'] = (int) $kamarId;
            }

            return redirect()
                ->route('dashboard', $parameter)
                ->with('status', "Status pembayaran diperbarui menjadi {$statusBaru->label()}.");
        }

        $parameter = ['pembayaran' => $pembayaran];

        if ($fromStatus !== 'semua') {
            $parameter['from_status'] = $fromStatus;
        }

        return redirect()
            ->route('pembayaran.show', $parameter)
            ->with('status', "Status pembayaran diperbarui menjadi {$statusBaru->label()}.");
    }

    // Menyajikan file bukti bayar dari storage privat dengan header no-store.
    public function bukti(Pembayaran $pembayaran): BinaryFileResponse
    {
        $disk = Storage::disk('local');

        abort_unless($disk->exists($pembayaran->bukti_bayar), 404);

        $response = response()->file($disk->path($pembayaran->bukti_bayar), [
            'Content-Type' => $disk->mimeType($pembayaran->bukti_bayar) ?: 'application/octet-stream',
        ]);

        $response->setPrivate();
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }

    // Menormalkan filter status pembayaran ke nilai yang diizinkan.
    private function filterStatus(string $status): string
    {
        $pilihanStatus = ['semua', ...array_map(fn (StatusPembayaran $case) => $case->value, StatusPembayaran::cases())];

        return in_array($status, $pilihanStatus, true) ? $status : 'semua';
    }
}
