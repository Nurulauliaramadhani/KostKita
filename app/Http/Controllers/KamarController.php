<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KamarController extends Controller
{
    public function index(Request $request)
    {
        $kamars = Kamar::query()
            ->when($request->q, fn ($q, $s) => $q->where('nomor_kamar', 'like', "%{$s}%"))
            ->orderBy('nomor_kamar')
            ->get();

        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.form', ['kamar' => new Kamar(['status_kamar' => 'Kosong'])]);
    }

    public function store(Request $request)
    {
        Kamar::create($this->validated($request));

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.form', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $kamar->update($this->validated($request, $kamar));

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->penghuniAktif()->exists()) {
            return back()->with('error', 'Kamar masih ditempati penghuni aktif dan tidak dapat dihapus.');
        }

        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil dihapus.');
    }

    private function validated(Request $request, ?Kamar $kamar = null): array
    {
        return $request->validate([
            'nomor_kamar' => ['required', 'string', 'max:20', Rule::unique('kamars', 'nomor_kamar')->ignore($kamar?->id)],
            'tipe_kamar' => ['required', 'string', 'max:50'],
            'harga_sewa' => ['required', 'integer', 'min:0'],
            'status_kamar' => ['required', Rule::in(['Kosong', 'Terisi', 'Booking'])],
        ]);
    }
}
