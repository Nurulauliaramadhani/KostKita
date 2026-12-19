<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    /** Admin: Data Pembayaran. Penghuni: Riwayat Pembayaran milik sendiri. */
    public function index(Request $request)
    {
        if (auth()->user()->isAdmin()) {
            $pembayarans = Pembayaran::with('penghuni.kamar')
                ->when($request->q, function ($q, $s) {
                    $q->whereHas('penghuni', function ($p) use ($s) {
                        $p->where('nama', 'like', "%{$s}%")
                          ->orWhereHas('kamar', fn ($k) => $k->where('nomor_kamar', 'like', "%{$s}%"));
                    });
                })
                ->orderByDesc('periode')
                ->orderBy('id')
                ->get();

            return view('pembayaran.index', compact('pembayarans'));
        }

        $penghuni = Penghuni::where('user_id', auth()->id())->first();
        $pembayarans = $penghuni
            ? $penghuni->pembayarans()->orderByDesc('periode')->get()
            : collect();

        return view('pembayaran.riwayat', compact('pembayarans', 'penghuni'));
    }

    public function create()
    {
        return view('pembayaran.form', [
            'pembayaran' => new Pembayaran(['status_pembayaran' => 'Belum Lunas', 'periode' => now()->startOfMonth()]),
            'penghunis' => $this->daftarPenghuni(),
        ]);
    }

    public function store(Request $request)
    {
        Pembayaran::create($this->validated($request));

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil dicatat.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('pembayaran.form', [
            'pembayaran' => $pembayaran,
            'penghunis' => $this->daftarPenghuni(),
        ]);
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $pembayaran->update($this->validated($request, $pembayaran));

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus.');
    }

    private function daftarPenghuni()
    {
        return Penghuni::with('kamar')->orderBy('nama')->get();
    }

    private function validated(Request $request, ?Pembayaran $pembayaran = null): array
    {
        $data = $request->validate([
            'penghuni_id' => ['required', 'exists:penghunis,id'],
            'periode' => ['required', 'date_format:Y-m'],
            'jumlah_bayar' => ['required', 'integer', 'min:0'],
            'status_pembayaran' => ['required', Rule::in(['Lunas', 'Belum Lunas'])],
            'tanggal_bayar' => ['nullable', 'date'],
        ]);

        $data['periode'] = $data['periode'] . '-01';

        $duplikat = Pembayaran::where('penghuni_id', $data['penghuni_id'])
            ->whereDate('periode', $data['periode'])
            ->when($pembayaran, fn ($q) => $q->where('id', '!=', $pembayaran->id))
            ->exists();

        if ($duplikat) {
            throw ValidationException::withMessages([
                'periode' => 'Pembayaran penghuni ini untuk periode tersebut sudah tercatat.',
            ]);
        }

        // Lunas tanpa tanggal => otomatis hari ini; Belum Lunas => tanggal dikosongkan
        if ($data['status_pembayaran'] === 'Lunas' && empty($data['tanggal_bayar'])) {
            $data['tanggal_bayar'] = now()->toDateString();
        }
        if ($data['status_pembayaran'] === 'Belum Lunas') {
            $data['tanggal_bayar'] = null;
        }

        return $data;
    }
}
