<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PenghuniController extends Controller
{
    public function index(Request $request)
    {
        $penghunis = Penghuni::with('kamar')
            ->when($request->q, fn ($q, $s) => $q->where('nama', 'like', "%{$s}%"))
            ->orderBy('tanggal_masuk')
            ->get();

        return view('penghuni.index', compact('penghunis'));
    }

    public function create()
    {
        return view('penghuni.form', [
            'penghuni' => new Penghuni(['status_huni' => 'Aktif', 'tanggal_masuk' => now()]),
            'kamars' => Kamar::orderBy('nomor_kamar')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'email' => ['nullable', 'email', 'unique:users,email'],
            'password' => ['nullable', 'required_with:email', Password::min(8)->letters()->numbers()],
        ]);
        $this->cekKamar($data);

        $userId = null;
        if (! empty($data['email'])) {
            $userId = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'penghuni',
            ])->id;
        }

        $penghuni = Penghuni::create([
            'user_id' => $userId,
            'kamar_id' => $data['kamar_id'] ?? null,
            'nama' => $data['nama'],
            'no_telp' => $data['no_telp'],
            'tanggal_masuk' => $data['tanggal_masuk'],
            'status_huni' => $data['status_huni'],
        ]);

        $this->sinkronStatusKamar($penghuni->kamar_id);

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil ditambahkan.');
    }

    public function edit(Penghuni $penghuni)
    {
        return view('penghuni.form', [
            'penghuni' => $penghuni,
            'kamars' => Kamar::orderBy('nomor_kamar')->get(),
        ]);
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $data = $request->validate($this->rules());
        $this->cekKamar($data, $penghuni);

        $kamarLama = $penghuni->kamar_id;
        $penghuni->update($data);

        $penghuni->user?->update(['name' => $data['nama']]);

        $this->sinkronStatusKamar($kamarLama);
        $this->sinkronStatusKamar($penghuni->kamar_id);

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(Penghuni $penghuni)
    {
        $kamarId = $penghuni->kamar_id;
        $user = $penghuni->user;

        $penghuni->delete();
        $user?->delete();
        $this->sinkronStatusKamar($kamarId);

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:30'],
            'kamar_id' => ['nullable', 'exists:kamars,id'],
            'tanggal_masuk' => ['required', 'date'],
            'status_huni' => ['required', Rule::in(['Aktif', 'Keluar'])],
        ];
    }

    /** Satu kamar tidak boleh ditempati lebih dari satu penghuni aktif. */
    private function cekKamar(array $data, ?Penghuni $penghuni = null): void
    {
        if (($data['status_huni'] ?? null) !== 'Aktif' || empty($data['kamar_id'])) {
            return;
        }

        $dipakai = Penghuni::where('kamar_id', $data['kamar_id'])
            ->where('status_huni', 'Aktif')
            ->when($penghuni, fn ($q) => $q->where('id', '!=', $penghuni->id))
            ->exists();

        if ($dipakai) {
            throw ValidationException::withMessages([
                'kamar_id' => 'Kamar tersebut sudah ditempati penghuni aktif lain.',
            ]);
        }
    }

    /** Perbarui status kamar: Terisi jika ada penghuni aktif, selain itu Kosong (kecuali sedang Booking). */
    private function sinkronStatusKamar(?int $kamarId): void
    {
        if (! $kamarId || ! ($kamar = Kamar::find($kamarId))) {
            return;
        }

        if ($kamar->penghuniAktif()->exists()) {
            $kamar->update(['status_kamar' => 'Terisi']);
        } elseif ($kamar->status_kamar === 'Terisi') {
            $kamar->update(['status_kamar' => 'Kosong']);
        }
    }
}
