<?php

namespace App\Http\Controllers;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenghuniController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $daftarPenghuni = Penghuni::query()
            ->with(['kamar', 'pembayaranTerbaru'])
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($query) use ($cari) {
                    $query->where('nama', 'like', "%{$cari}%")
                        ->orWhere('no_hp', 'like', "%{$cari}%")
                        ->orWhereHas('kamar', fn ($kamar) => $kamar->where('no_kamar', 'like', "%{$cari}%"));
                });
            })
            ->latest()
            ->get();

        return view('penghuni.index', compact('daftarPenghuni', 'cari'));
    }

    public function create(): View
    {
        $daftarKamar = Kamar::where('status', StatusKamar::Tersedia)
            ->orderBy('no_kamar')
            ->get();

        return view('penghuni.create', compact('daftarKamar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $penghuni = DB::transaction(function () use ($data) {
            $kamar = Kamar::whereKey($data['kamar_id'])->lockForUpdate()->firstOrFail();

            $this->pastikanKamarTersedia($kamar);

            $penghuni = Penghuni::create($data);
            $kamar->update(['status' => StatusKamar::Terisi]);

            return $penghuni;
        });

        return redirect()
            ->route('penghuni.index')
            ->with('status', "Penghuni {$penghuni->nama} berhasil ditambahkan.");
    }

    public function show(Penghuni $penghuni): View
    {
        $penghuni->load(['kamar', 'pembayaran']);

        return view('penghuni.show', compact('penghuni'));
    }

    public function edit(Penghuni $penghuni): View
    {
        $daftarKamar = Kamar::where('status', StatusKamar::Tersedia)
            ->orWhereKey($penghuni->kamar_id)
            ->orderBy('no_kamar')
            ->get();

        return view('penghuni.edit', compact('penghuni', 'daftarKamar'));
    }

    public function update(Request $request, Penghuni $penghuni): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $penghuni) {
            $penghuni = Penghuni::whereKey($penghuni->id)->lockForUpdate()->firstOrFail();
            $kamarLama = $penghuni->kamar;
            $kamarBaru = Kamar::whereKey($data['kamar_id'])->lockForUpdate()->firstOrFail();

            if ($kamarBaru->id !== $kamarLama?->id) {
                $this->pastikanKamarTersedia($kamarBaru);

                $kamarLama?->update(['status' => StatusKamar::Tersedia]);
                $kamarBaru->update(['status' => StatusKamar::Terisi]);
            }

            $penghuni->update($data);
        });

        return redirect()
            ->route('penghuni.index')
            ->with('status', "Data penghuni {$penghuni->nama} berhasil diperbarui.");
    }

    public function destroy(Penghuni $penghuni): RedirectResponse
    {
        $nama = $penghuni->nama;

        DB::transaction(function () use ($penghuni) {
            $kamar = $penghuni->kamar;

            $penghuni->delete();

            if ($kamar !== null) {
                $kamar->update(['status' => StatusKamar::Tersedia]);
            }
        });

        return redirect()
            ->route('penghuni.index')
            ->with('status', "Penghuni {$nama} berhasil dihapus. Kamar kembali tersedia.");
    }

    /**
     * @return array{nama: string, no_hp: string, kamar_id: int, alamat_asal: string|null, tanggal_masuk: string|null}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'kamar_id' => ['required', 'integer', 'exists:kamar,id'],
            'alamat_asal' => ['nullable', 'string', 'max:255'],
            'tanggal_masuk' => ['nullable', 'date'],
        ], [
            'nama.required' => 'Nama penghuni wajib diisi.',
            'nama.max' => 'Nama penghuni maksimal 100 karakter.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'kamar_id.required' => 'Kamar wajib dipilih.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'alamat_asal.max' => 'Alamat asal maksimal 255 karakter.',
            'tanggal_masuk.date' => 'Tanggal masuk tidak valid.',
        ]);
    }

    private function pastikanKamarTersedia(Kamar $kamar): void
    {
        if ($kamar->status !== StatusKamar::Tersedia || $kamar->penghuniAktif()->exists()) {
            throw ValidationException::withMessages([
                'kamar_id' => 'Kamar ini sudah terisi. Pilih kamar yang masih tersedia.',
            ]);
        }
    }
}
