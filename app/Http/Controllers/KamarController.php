<?php

namespace App\Http\Controllers;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KamarController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'semua');

        if (! in_array($status, ['semua', 'tersedia', 'terisi'], true)) {
            $status = 'semua';
        }

        $daftarKamar = Kamar::query()
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->orderBy('no_kamar')
            ->get();

        $jumlah = [
            'semua' => Kamar::count(),
            'tersedia' => Kamar::where('status', StatusKamar::Tersedia)->count(),
            'terisi' => Kamar::where('status', StatusKamar::Terisi)->count(),
        ];

        return view('kamar.index', compact('daftarKamar', 'status', 'jumlah'));
    }

    public function create(): View
    {
        return view('kamar.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Kamar::create([
            ...$data,
            'status' => StatusKamar::Tersedia,
        ]);

        return redirect()
            ->route('kamar.index')
            ->with('status', "Kamar {$data['no_kamar']} berhasil ditambahkan.");
    }

    public function show(Kamar $kamar): View
    {
        $kamar->load(['penghuniAktif', 'pembayaran']);

        return view('kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar): View
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        $data = $this->validated($request, $kamar);

        $kamar->update($data);

        return redirect()
            ->route('kamar.index')
            ->with('status', "Kamar {$kamar->no_kamar} berhasil diperbarui.");
    }

    public function destroy(Kamar $kamar): RedirectResponse
    {
        if ($kamar->penghuniAktif()->exists() || $kamar->pembayaran()->exists()) {
            return back()->with(
                'error',
                "Kamar {$kamar->no_kamar} tidak bisa dihapus karena masih punya penghuni atau riwayat pembayaran.",
            );
        }

        $noKamar = $kamar->no_kamar;
        $kamar->delete();

        return redirect()
            ->route('kamar.index')
            ->with('status', "Kamar {$noKamar} berhasil dihapus.");
    }

    /**
     * @return array{no_kamar: string, tipe: string, harga: string}
     */
    private function validated(Request $request, ?Kamar $kamar = null): array
    {
        return $request->validate([
            'no_kamar' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kamar', 'no_kamar')->ignore($kamar?->id),
            ],
            'tipe' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
        ], [
            'no_kamar.required' => 'Nomor kamar wajib diisi.',
            'no_kamar.unique' => 'Nomor kamar sudah dipakai.',
            'no_kamar.max' => 'Nomor kamar maksimal 20 karakter.',
            'tipe.required' => 'Tipe kamar wajib diisi.',
            'tipe.max' => 'Tipe kamar maksimal 100 karakter.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh negatif.',
        ]);
    }
}
