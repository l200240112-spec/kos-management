<?php

namespace App\Http\Controllers;

use App\Enums\StatusKamar;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenghuniController extends Controller
{
    // Menampilkan daftar penghuni dengan filter dropdown kamar terisi.
    public function index(Request $request): View
    {
        $kamarTerisi = Kamar::query()
            ->where('status', StatusKamar::Terisi)
            ->whereHas('penghuniAktif')
            ->urutNoKamar()
            ->get();

        $kamarDipilih = $kamarTerisi->firstWhere('id', (int) $request->query('kamar_id', 0));

        $daftarPenghuni = Penghuni::query()
            ->with(['kamar', 'pembayaranTerakhir'])
            ->when($kamarDipilih !== null, fn ($query) => $query->where('kamar_id', $kamarDipilih->id))
            ->orderBy('nama')
            ->get();

        return view('penghuni.index', compact('daftarPenghuni', 'kamarTerisi', 'kamarDipilih'));
    }

    // Menampilkan form tambah penghuni dengan pilihan kamar tersedia.
    public function create(): View
    {
        $daftarKamar = Kamar::query()
            ->where('status', StatusKamar::Tersedia)
            ->urutNoKamar()
            ->get();

        return view('penghuni.create', compact('daftarKamar'));
    }

    // Menyimpan penghuni baru dalam transaksi dan menandai kamarnya terisi.
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $kamar = Kamar::query()->lockForUpdate()->findOrFail($data['kamar_id']);

            if ($kamar->status !== StatusKamar::Tersedia) {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Kamar ini sudah dihuni penghuni lain.',
                ]);
            }

            Penghuni::create($data);
            $kamar->update(['status' => StatusKamar::Terisi]);
        });

        $tujuan = $request->input('from') === 'dashboard'
            ? route('dashboard')
            : route('penghuni.index');

        return redirect()
            ->to($tujuan)
            ->with('status', "Penghuni {$data['nama']} berhasil ditambahkan.");
    }

    // Menampilkan detail penghuni beserta riwayat pembayarannya.
    public function show(Penghuni $penghuni): View
    {
        $penghuni->load([
            'kamar',
            'pembayaranTerakhir',
            'pembayaran' => fn ($query) => $query->latest('created_at'),
        ]);

        return view('penghuni.show', compact('penghuni'));
    }

    // Menampilkan form ubah penghuni dengan pilihan kamar tersedia atau kamar saat ini.
    public function edit(Penghuni $penghuni): View
    {
        $daftarKamar = Kamar::query()
            ->where(function ($query) use ($penghuni) {
                $query->where('status', StatusKamar::Tersedia)
                    ->orWhere('id', $penghuni->kamar_id);
            })
            ->urutNoKamar()
            ->get();

        return view('penghuni.edit', compact('penghuni', 'daftarKamar'));
    }

    // Memperbarui data penghuni dan memindahkan status kamar bila kamar berubah.
    public function update(Request $request, Penghuni $penghuni): RedirectResponse
    {
        $data = $this->validated($request, $penghuni);

        DB::transaction(function () use ($data, $penghuni) {
            $kamarBaru = Kamar::query()->lockForUpdate()->findOrFail($data['kamar_id']);
            $kamarLama = $penghuni->kamar;
            $pindahKamar = $kamarLama?->id !== $kamarBaru->id;

            if ($pindahKamar && $kamarBaru->status !== StatusKamar::Tersedia) {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Kamar ini sudah dihuni penghuni lain.',
                ]);
            }

            $penghuni->update($data);

            if ($pindahKamar) {
                $kamarLama?->update(['status' => StatusKamar::Tersedia]);
                $kamarBaru->update(['status' => StatusKamar::Terisi]);
            }
        });

        return redirect()
            ->route('penghuni.index')
            ->with('status', "Data penghuni {$penghuni->nama} berhasil diperbarui.");
    }

    // Menghapus penghuni, semua pembayarannya, file bukti, lalu mengosongkan kamar.
    public function destroy(Penghuni $penghuni): RedirectResponse
    {
        $nama = $penghuni->nama;
        $berkasBukti = [];

        DB::transaction(function () use ($penghuni, &$berkasBukti) {
            $kamar = $penghuni->kamar;

            $pembayaran = $penghuni->pembayaran()->get();
            $berkasBukti = $pembayaran->pluck('bukti_bayar')->filter()->all();

            $penghuni->pembayaran()->delete();
            $penghuni->delete();

            if ($kamar && ! $kamar->penghuniAktif()->exists()) {
                $kamar->update(['status' => StatusKamar::Tersedia]);
            }
        });

        Storage::disk('local')->delete($berkasBukti);

        return redirect()
            ->route('penghuni.index')
            ->with('status', "Penghuni {$nama} berhasil dihapus. Kamar kembali tersedia.");
    }

    // Memvalidasi input penghuni dan memastikan satu kamar hanya untuk satu penghuni.
    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Penghuni $penghuni = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat_asal' => ['required', 'string', 'max:255'],
            'tanggal_masuk' => ['required', 'date'],
            'kamar_id' => [
                'required',
                'integer',
                'exists:kamar,id',
                Rule::unique('penghuni', 'kamar_id')->ignore($penghuni?->id),
            ],
        ], [
            'nama.required' => 'Nama penghuni wajib diisi.',
            'nama.max' => 'Nama penghuni maksimal 100 karakter.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'alamat_asal.required' => 'Alamat asal wajib diisi.',
            'alamat_asal.max' => 'Alamat asal maksimal 255 karakter.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date' => 'Tanggal masuk tidak valid.',
            'kamar_id.required' => 'Nomor kamar wajib dipilih.',
            'kamar_id.exists' => 'Nomor kamar tidak ditemukan.',
            'kamar_id.unique' => 'Kamar ini sudah dihuni penghuni lain.',
        ]);
    }
}
