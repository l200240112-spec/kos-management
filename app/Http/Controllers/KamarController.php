<?php

namespace App\Http\Controllers;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            ->urutNoKamar()
            ->get();

        $jumlah = [
            'semua' => Kamar::count(),
            'tersedia' => Kamar::where('status', StatusKamar::Tersedia)->count(),
            'terisi' => Kamar::where('status', StatusKamar::Terisi)->count(),
        ];

        return view('kamar.index', compact('daftarKamar', 'status', 'jumlah'));
    }

    public function show(Kamar $kamar): View
    {
        return view('kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar): View
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        $data = $this->validated($request);

        $kamar->update($data);

        return redirect()
            ->route('kamar.index')
            ->with('status', "Kamar {$kamar->no_kamar} berhasil diperbarui.");
    }

    /**
     * @return array{tipe: string, harga: string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'tipe' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
        ], [
            'tipe.required' => 'Tipe kamar wajib diisi.',
            'tipe.max' => 'Tipe kamar maksimal 100 karakter.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh negatif.',
        ]);
    }
}
