<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $daftarPembayaran = Pembayaran::query()
            ->with(['kamar', 'penghuni'])
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->orderByRaw("CASE WHEN status = ? THEN 0 WHEN status = ? THEN 1 ELSE 2 END", [
                StatusPembayaran::MenungguValidasi->value,
                StatusPembayaran::BelumLunas->value,
            ])
            ->orderByDesc('created_at')
            ->get();

        $jumlah = [
            'semua' => Pembayaran::count(),
            'menunggu_validasi' => Pembayaran::where('status', StatusPembayaran::MenungguValidasi)->count(),
            'lunas' => Pembayaran::where('status', StatusPembayaran::Lunas)->count(),
            'belum_lunas' => Pembayaran::where('status', StatusPembayaran::BelumLunas)->count(),
        ];

        return view('pembayaran.index', compact('daftarPembayaran', 'status', 'jumlah'));
    }

    public function create(): View
    {
        $daftarKamar = Kamar::orderBy('no_kamar')->get();
        $daftarPenghuni = Penghuni::orderBy('nama')->get();

        return view('pembayaran.create', compact('daftarKamar', 'daftarPenghuni'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);

        $data['bukti_bayar'] = $request->file('bukti')->store('bukti-bayar/'.now()->year, 'local');
        $data['status'] = StatusPembayaran::MenungguValidasi;

        Pembayaran::create($data);

        return redirect()
            ->route('pembayaran.index')
            ->with('status', 'Pembayaran berhasil ditambahkan.');
    }

    public function edit(Pembayaran $pembayaran): View
    {
        $daftarKamar = Kamar::orderBy('no_kamar')->get();
        $daftarPenghuni = Penghuni::orderBy('nama')->get();

        return view('pembayaran.edit', compact('pembayaran', 'daftarKamar', 'daftarPenghuni'));
    }

    public function update(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $data = $this->validated($request, false);

        if ($request->hasFile('bukti')) {
            $pathBaru = $request->file('bukti')->store('bukti-bayar/'.now()->year, 'local');

            if ($pembayaran->bukti_bayar && Storage::disk('local')->exists($pembayaran->bukti_bayar)) {
                Storage::disk('local')->delete($pembayaran->bukti_bayar);
            }

            $data['bukti_bayar'] = $pathBaru;
        }

        $pembayaran->update($data);

        return redirect()
            ->route('pembayaran.index')
            ->with('status', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran): RedirectResponse
    {
        DB::transaction(function () use ($pembayaran) {
            if ($pembayaran->bukti_bayar && Storage::disk('local')->exists($pembayaran->bukti_bayar)) {
                Storage::disk('local')->delete($pembayaran->bukti_bayar);
            }

            $pembayaran->delete();
        });

        return redirect()
            ->route('pembayaran.index')
            ->with('status', 'Pembayaran berhasil dihapus.');
    }

    public function validasi(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([StatusPembayaran::Lunas->value, StatusPembayaran::BelumLunas->value])],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        $pembayaran->update([
            'status' => $data['status'],
            'divalidasi_pada' => now(),
        ]);

        return back()->with('status', 'Status pembayaran diperbarui menjadi '.StatusPembayaran::from($data['status'])->label().'.');
    }

    public function bukti(Pembayaran $pembayaran): StreamedResponse
    {
        $disk = Storage::disk('local');

        abort_unless($pembayaran->bukti_bayar && $disk->exists($pembayaran->bukti_bayar), 404);

        return $disk->response($pembayaran->bukti_bayar);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, bool $wajibBukti): array
    {
        $data = $request->validate([
            'kamar_id' => ['required', 'integer', 'exists:kamar,id'],
            'penghuni_id' => ['nullable', 'integer', Rule::exists('penghuni', 'id')->where('kamar_id', $request->input('kamar_id'))],
            'nama_pengirim' => ['required', 'string', 'max:100'],
            'periode_bulan' => ['nullable', 'integer', 'between:1,12'],
            'periode_tahun' => ['nullable', 'integer', 'digits:4'],
            'nominal' => ['nullable', 'numeric', 'min:0'],
            'bukti' => [$wajibBukti ? 'required' : 'nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'kamar_id.required' => 'Kamar wajib dipilih.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'penghuni_id.exists' => 'Penghuni yang dipilih tidak berada di kamar itu.',
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'nama_pengirim.max' => 'Nama pengirim maksimal 100 karakter.',
            'periode_bulan.integer' => 'Periode bulan harus berupa angka.',
            'periode_bulan.between' => 'Periode bulan harus antara 1 dan 12.',
            'periode_tahun.integer' => 'Periode tahun harus berupa angka.',
            'periode_tahun.digits' => 'Periode tahun harus 4 digit.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal tidak boleh negatif.',
            'bukti.required' => 'Foto bukti pembayaran wajib diunggah.',
            'bukti.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti.mimes' => 'Format bukti harus JPG, JPEG, atau PNG.',
            'bukti.max' => 'Ukuran bukti maksimal 2 MB.',
        ]);

        unset($data['bukti']);

        return $data;
    }
}
