<?php

namespace App\Http\Controllers;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenghuniController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $daftarPenghuni = Penghuni::query()
            ->with(['kamar', 'pembayaranTerakhir'])
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('nama', 'like', "%{$cari}%")
                        ->orWhere('no_hp', 'like', "%{$cari}%")
                        ->orWhereHas('kamar', fn ($kamar) => $kamar->where('no_kamar', 'like', "%{$cari}%"));
                });
            })
            ->orderBy('nama')
            ->get();

        return view('penghuni.index', compact('daftarPenghuni', 'cari'));
    }

    public function create(): View
    {
        return view('penghuni.create', [
            'daftarKamar' => $this->kamarTersedia(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        try {
            DB::transaction(function () use ($data) {
                $kamar = Kamar::query()->lockForUpdate()->findOrFail($data['kamar_id']);

                if ($kamar->status !== StatusKamar::Tersedia) {
                    throw ValidationException::withMessages([
                        'kamar_id' => 'Kamar ini sudah dihuni.',
                    ]);
                }

                Penghuni::create($data);
                $kamar->update(['status' => StatusKamar::Terisi]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'kamar_id' => 'Kamar ini sudah dihuni.',
            ]);
        }

        return redirect()
            ->route('penghuni.index')
            ->with('status', "Penghuni {$data['nama']} berhasil ditambahkan.");
    }

    public function show(Penghuni $penghuni): View
    {
        $penghuni->load([
            'kamar',
            'pembayaranTerakhir',
            'pembayaran' => fn ($query) => $query->latest('id'),
        ]);

        return view('penghuni.show', compact('penghuni'));
    }

    public function edit(Penghuni $penghuni): View
    {
        return view('penghuni.edit', [
            'penghuni' => $penghuni,
            'daftarKamar' => $this->kamarTersedia($penghuni),
        ]);
    }

    public function update(Request $request, Penghuni $penghuni): RedirectResponse
    {
        $data = $this->validated($request, $penghuni);

        try {
            DB::transaction(function () use ($data, $penghuni) {
                $kamarBaru = Kamar::query()->lockForUpdate()->findOrFail($data['kamar_id']);
                $kamarLama = $penghuni->kamar;
                $pindahKamar = $kamarBaru->id !== $penghuni->kamar_id;

                if ($pindahKamar && $kamarBaru->status !== StatusKamar::Tersedia) {
                    throw ValidationException::withMessages([
                        'kamar_id' => 'Kamar ini sudah dihuni.',
                    ]);
                }

                $penghuni->update($data);

                if ($pindahKamar) {
                    $kamarLama?->update(['status' => StatusKamar::Tersedia]);
                    $kamarBaru->update(['status' => StatusKamar::Terisi]);
                }
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'kamar_id' => 'Kamar ini sudah dihuni.',
            ]);
        }

        return redirect()
            ->route('penghuni.index')
            ->with('status', "Penghuni {$penghuni->nama} berhasil diperbarui.");
    }

    public function destroy(Penghuni $penghuni): RedirectResponse
    {
        $nama = $penghuni->nama;

        DB::transaction(function () use ($penghuni) {
            $penghuni->kamar?->update(['status' => StatusKamar::Tersedia]);
            $penghuni->delete();
        });

        return redirect()
            ->route('penghuni.index')
            ->with('status', "Penghuni {$nama} berhasil dihapus.");
    }

    /**
     * @return Collection<int, Kamar>
     */
    private function kamarTersedia(?Penghuni $penghuni = null)
    {
        return Kamar::query()
            ->where(function ($query) use ($penghuni) {
                $query->where('status', StatusKamar::Tersedia);

                if ($penghuni) {
                    $query->orWhereKey($penghuni->kamar_id);
                }
            })
            ->orderBy('no_kamar')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Penghuni $penghuni = null): array
    {
        $kamarUnik = Rule::unique('penghuni', 'kamar_id')->ignore($penghuni?->id);

        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat_asal' => ['nullable', 'string', 'max:255'],
            'tanggal_masuk' => ['nullable', 'date'],
            'kamar_id' => ['required', 'integer', 'exists:kamar,id', $kamarUnik],
        ], [
            'nama.required' => 'Nama penghuni wajib diisi.',
            'nama.max' => 'Nama penghuni maksimal 255 karakter.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'alamat_asal.max' => 'Alamat asal maksimal 255 karakter.',
            'tanggal_masuk.date' => 'Tanggal masuk tidak valid.',
            'kamar_id.required' => 'Kamar wajib dipilih.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'kamar_id.unique' => 'Kamar ini sudah dihuni.',
        ]);
    }
}
