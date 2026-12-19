<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return auth()->user()->isAdmin() ? $this->admin() : $this->penghuni();
    }

    private function admin()
    {
        $totalKamar = Kamar::count();
        $terisi = Kamar::where('status_kamar', 'Terisi')->count();
        $kosong = Kamar::where('status_kamar', 'Kosong')->count();
        $persen = $totalKamar > 0 ? (int) round($terisi / $totalKamar * 100) : 0;
        $belumLunas = Pembayaran::where('status_pembayaran', 'Belum Lunas')->count();
        $totalBayar = Pembayaran::where('status_pembayaran', 'Lunas')->sum('jumlah_bayar');

        // 5 periode terakhir untuk grafik batang
        $bars = Pembayaran::where('status_pembayaran', 'Lunas')
            ->select('periode', DB::raw('SUM(jumlah_bayar) as total'))
            ->groupBy('periode')
            ->orderByDesc('periode')
            ->limit(5)
            ->get()
            ->reverse()
            ->values();
        $maks = max(1, (int) $bars->max('total'));

        // Aktivitas terbaru
        $aktivitas = [];
        if ($p = Pembayaran::with('penghuni.kamar')->latest('updated_at')->latest('id')->first()) {
            $aktivitas[] = 'Pembayaran kamar ' . ($p->penghuni?->kamar?->nomor_kamar ?? '-');
        }
        if ($k = Kamar::latest('updated_at')->latest('id')->first()) {
            $aktivitas[] = 'Status kamar ' . $k->nomor_kamar . ' diperbarui';
        }
        if ($h = Penghuni::latest('created_at')->latest('id')->first()) {
            $aktivitas[] = 'Data penghuni ditambahkan';
        }

        return view('dashboard.admin', compact(
            'totalKamar', 'terisi', 'kosong', 'persen', 'belumLunas', 'totalBayar', 'bars', 'maks', 'aktivitas'
        ));
    }

    private function penghuni()
    {
        $penghuni = Penghuni::with('kamar')->where('user_id', auth()->id())->first();
        $tagihan = $terakhir = null;

        if ($penghuni) {
            $tagihan = $penghuni->pembayarans()->orderByDesc('periode')->first();
            $terakhir = $penghuni->pembayarans()->where('status_pembayaran', 'Lunas')->orderByDesc('periode')->first();
        }

        return view('dashboard.penghuni', compact('penghuni', 'tagihan', 'terakhir'));
    }
}
