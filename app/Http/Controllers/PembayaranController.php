<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'semua');

        if (! in_array($status, ['semua', 'menunggu_validasi', 'lunas', 'belum_lunas'], true)) {
            $status = 'semua';
        }

        $cari = trim((string) $request->query('cari', ''));

        $daftarPembayaran = Pembayaran::query()
            ->with('kamar')
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('nama_pengirim', 'like', "%{$cari}%")
                        ->orWhereHas('kamar', fn ($kamar) => $kamar->where('no_kamar', 'like', "%{$cari}%"));
                });
            })
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [StatusPembayaran::MenungguValidasi->value])
            ->latest('id')
            ->get();

        $jumlah = [
            'semua' => Pembayaran::count(),
            'menunggu_validasi' => Pembayaran::where('status', StatusPembayaran::MenungguValidasi)->count(),
            'lunas' => Pembayaran::where('status', StatusPembayaran::Lunas)->count(),
            'belum_lunas' => Pembayaran::where('status', StatusPembayaran::BelumLunas)->count(),
        ];

        return view('pembayaran.index', compact('daftarPembayaran', 'status', 'cari', 'jumlah'));
    }

    public function create(): View
    {
        return view('pembayaran.create', [
            'daftarKamar' => Kamar::query()->orderBy('no_kamar')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $kamar = Kamar::findOrFail($data['kamar_id']);
        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'local');

        try {
            Pembayaran::create([
                'kamar_id' => $kamar->id,
                'penghuni_id' => $kamar->penghuniAktif?->id,
                'nama_pengirim' => $data['nama_pengirim'],
                'bukti_bayar' => $path,
                'status' => StatusPembayaran::MenungguValidasi,
                'nominal' => $data['nominal'],
                'periode' => $data['periode'],
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }

        return redirect()
            ->route('pembayaran.index')
            ->with('status', 'Pembayaran berhasil ditambahkan.');
    }

    public function show(Pembayaran $pembayaran): View
    {
        $pembayaran->load(['kamar', 'penghuni']);

        return view('pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran): View
    {
        return view('pembayaran.edit', [
            'pembayaran' => $pembayaran,
            'daftarKamar' => Kamar::query()->orderBy('no_kamar')->get(),
        ]);
    }

    public function update(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $data = $this->validated($request, $pembayaran);
        $kamar = Kamar::findOrFail($data['kamar_id']);
        $pathBaru = null;
        $pathLama = $pembayaran->bukti_bayar;

        if ($request->hasFile('bukti_bayar')) {
            $pathBaru = $request->file('bukti_bayar')->store('bukti-bayar', 'local');
            $data['bukti_bayar'] = $pathBaru;
        } else {
            unset($data['bukti_bayar']);
        }

        $data['penghuni_id'] = $kamar->penghuniAktif?->id;

        try {
            $pembayaran->update($data);
        } catch (\Throwable $exception) {
            if ($pathBaru !== null) {
                Storage::disk('local')->delete($pathBaru);
            }

            throw $exception;
        }

        if ($pathBaru !== null) {
            Storage::disk('local')->delete($pathLama);
        }

        return redirect()
            ->route('pembayaran.index')
            ->with('status', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran): RedirectResponse
    {
        $path = $pembayaran->bukti_bayar;
        $pembayaran->delete();
        Storage::disk('local')->delete($path);

        return redirect()
            ->route('pembayaran.index')
            ->with('status', 'Pembayaran berhasil dihapus.');
    }

    public function status(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([StatusPembayaran::Lunas->value, StatusPembayaran::BelumLunas->value]),
            ],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status hanya boleh Lunas atau Belum Lunas.',
        ]);

        $pembayaran->update([
            'status' => $data['status'],
            'divalidasi_pada' => now(),
        ]);

        return back()->with('status', 'Status pembayaran berhasil diperbarui.');
    }

    public function bukti(Pembayaran $pembayaran): StreamedResponse
    {
        $disk = Storage::disk('local');

        abort_unless($disk->exists($pembayaran->bukti_bayar), 404);

        return $disk->response($pembayaran->bukti_bayar, null, [
            'Content-Type' => $disk->mimeType($pembayaran->bukti_bayar),
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Pembayaran $pembayaran = null): array
    {
        return $request->validate([
            'kamar_id' => ['required', 'integer', 'exists:kamar,id'],
            'nama_pengirim' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'periode' => ['required', 'string', 'max:50'],
            'bukti_bayar' => [
                $pembayaran ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'kamar_id.required' => 'Kamar wajib dipilih.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'nama_pengirim.max' => 'Nama pengirim maksimal 255 karakter.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal tidak boleh negatif.',
            'periode.required' => 'Periode wajib diisi.',
            'periode.max' => 'Periode maksimal 50 karakter.',
            'bukti_bayar.required' => 'Foto bukti pembayaran wajib diunggah.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_bayar.mimes' => 'Bukti pembayaran harus berformat JPG atau PNG.',
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);
    }
}
