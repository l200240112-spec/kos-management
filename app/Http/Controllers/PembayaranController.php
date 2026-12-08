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
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'semua');
        $pilihanStatus = ['semua', ...array_map(fn (StatusPembayaran $case) => $case->value, StatusPembayaran::cases())];

        if (! in_array($status, $pilihanStatus, true)) {
            $status = 'semua';
        }

        $pencarian = trim((string) $request->query('q', ''));

        $daftarPembayaran = Pembayaran::query()
            ->with('kamar')
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->when($pencarian !== '', function ($query) use ($pencarian) {
                $query->where(function ($query) use ($pencarian) {
                    $query->where('nama_pengirim', 'like', "%{$pencarian}%")
                        ->orWhereHas('kamar', fn ($kamar) => $kamar->where('no_kamar', 'like', "%{$pencarian}%"));
                });
            })
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [StatusPembayaran::MenungguValidasi->value])
            ->latest('created_at')
            ->get();

        $jumlah = ['semua' => Pembayaran::count()];

        foreach (StatusPembayaran::cases() as $case) {
            $jumlah[$case->value] = Pembayaran::where('status', $case)->count();
        }

        return view('pembayaran.index', compact('daftarPembayaran', 'status', 'jumlah', 'pencarian'));
    }

    public function create(): View
    {
        $daftarKamar = Kamar::query()->orderBy('no_kamar')->get();

        return view('pembayaran.create', compact('daftarKamar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti-bayar', 'local');
        $data['status'] = StatusPembayaran::MenungguValidasi;

        Pembayaran::create($data);

        return redirect()
            ->route('pembayaran.index')
            ->with('status', 'Pembayaran berhasil ditambahkan.');
    }

    public function show(Pembayaran $pembayaran): View
    {
        $pembayaran->load('kamar', 'penghuni');

        return view('pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran): View
    {
        $daftarKamar = Kamar::query()->orderBy('no_kamar')->get();

        return view('pembayaran.edit', compact('pembayaran', 'daftarKamar'));
    }

    public function update(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $data = $this->validated($request, $pembayaran);
        $buktiLama = $pembayaran->bukti_bayar;

        if ($request->hasFile('bukti_bayar')) {
            $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti-bayar', 'local');
        }

        $pembayaran->update($data);

        if (isset($data['bukti_bayar']) && $buktiLama !== $data['bukti_bayar']) {
            Storage::disk('local')->delete($buktiLama);
        }

        return redirect()
            ->route('pembayaran.show', $pembayaran)
            ->with('status', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran): RedirectResponse
    {
        Storage::disk('local')->delete($pembayaran->bukti_bayar);
        $pembayaran->delete();

        return redirect()
            ->route('pembayaran.index')
            ->with('status', 'Pembayaran berhasil dihapus.');
    }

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

        $pembayaran->update([
            'status' => $statusBaru,
            'divalidasi_pada' => now(),
        ]);

        return back()->with('status', "Status pembayaran diperbarui menjadi {$statusBaru->label()}.");
    }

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

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Pembayaran $pembayaran = null): array
    {
        return $request->validate([
            'kamar_id' => ['required', 'integer', 'exists:kamar,id'],
            'nama_pengirim' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'periode' => ['required', 'string', 'max:50'],
            'bukti_bayar' => [
                $pembayaran ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'kamar_id.required' => 'Nomor kamar wajib dipilih.',
            'kamar_id.exists' => 'Nomor kamar tidak ditemukan.',
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'nama_pengirim.max' => 'Nama pengirim maksimal 100 karakter.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal tidak boleh negatif.',
            'periode.required' => 'Periode wajib diisi.',
            'periode.max' => 'Periode maksimal 50 karakter.',
            'bukti_bayar.required' => 'Foto bukti pembayaran wajib diunggah.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_bayar.mimes' => 'Foto harus berformat JPG atau PNG.',
            'bukti_bayar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }
}
