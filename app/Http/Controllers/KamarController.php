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
    // Menampilkan daftar kamar dengan filter status dan jumlah per status.
    public function index(Request $request): View
    {
        $status = $request->query('status', 'semua');

        if (! in_array($status, ['semua', 'tersedia', 'terisi'], true)) {
            $status = 'semua';
        }

        $daftarKamar = Kamar::query()
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->urutNoKamar()
            ->get();

        $jumlah = [
            'semua' => Kamar::count(),
            'tersedia' => Kamar::where('status', StatusKamar::Tersedia)->count(),
            'terisi' => Kamar::where('status', StatusKamar::Terisi)->count(),
        ];

        return view('kamar.index', compact('daftarKamar', 'status', 'jumlah'));
    }

    // Menampilkan detail satu kamar.
    public function show(Kamar $kamar): View
    {
        return view('kamar.show', compact('kamar'));
    }

    // Menampilkan form ubah kamar sambil membawa filter status asal.
    public function edit(Request $request, Kamar $kamar): View
    {
        $status = $this->filterStatus((string) $request->query('status', 'semua'));

        return view('kamar.edit', compact('kamar', 'status'));
    }

    // Memvalidasi dan menyimpan perubahan tipe serta harga kamar.
    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        $data = $this->validated($request);
        $status = $this->filterStatus((string) $request->input('status', 'semua'));

        $kamar->update($data);

        $tujuan = route('kamar.index', $status === 'semua' ? [] : ['status' => $status]);

        return redirect()
            ->to($tujuan)
            ->with('status', "Kamar {$kamar->no_kamar} berhasil diperbarui.");
    }

    // Menormalkan filter status kamar ke nilai yang diizinkan.
    private function filterStatus(string $status): string
    {
        return in_array($status, ['semua', 'tersedia', 'terisi'], true) ? $status : 'semua';
    }

    // Memvalidasi input ubah kamar beserta pesan kesalahan berbahasa Indonesia.
    /**
     * @return array{tipe: string, harga: string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'tipe' => ['required', 'string', Rule::in(Kamar::TIPE_KAMAR)],
            'harga' => ['required', 'numeric', 'min:0'],
        ], [
            'tipe.required' => 'Tipe kamar wajib diisi.',
            'tipe.in' => 'Tipe kamar harus AC atau Non-AC.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh negatif.',
        ]);
    }
}
