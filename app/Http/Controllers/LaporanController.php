<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $totalTercatat = Pembayaran::where('status_pembayaran', 'Lunas')->sum('jumlah_bayar');
        $jumlahLunas = Pembayaran::where('status_pembayaran', 'Lunas')->count();
        $jumlahBelum = Pembayaran::where('status_pembayaran', 'Belum Lunas')->count();
        $periodeBerjalan = Pembayaran::max('periode');

        $rekap = Pembayaran::select(
                'periode',
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw("SUM(CASE WHEN status_pembayaran = 'Lunas' THEN jumlah_bayar ELSE 0 END) as total")
            )
            ->groupBy('periode')
            ->orderByDesc('periode')
            ->get();

        return view('laporan.index', compact('totalTercatat', 'jumlahLunas', 'jumlahBelum', 'periodeBerjalan', 'rekap'));
    }
}
