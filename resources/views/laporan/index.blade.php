@extends('layouts.app')
@section('title', 'Laporan Pembayaran')

@section('content')
    <h1 class="page-title">Laporan Pembayaran</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    <div class="stats three">
        <div class="stat">
            <div class="lbl">Total Tercatat</div>
            <div class="val">{{ \App\Support\Fmt::rpShort($totalTercatat) }}</div>
            <div class="note">Periode berjalan</div>
        </div>
        <div class="stat">
            <div class="lbl">Pembayaran Lunas</div>
            <div class="val">{{ $jumlahLunas }}</div>
            <div class="note">Transaksi</div>
        </div>
        <div class="stat amber">
            <div class="lbl">Belum Lunas</div>
            <div class="val">{{ $jumlahBelum }}</div>
            <div class="note">Perlu tindak lanjut</div>
        </div>
    </div>

    <div class="panel">
        <h2>Rekap Pembayaran Bulanan</h2>
        <p class="sub">Periode: {{ $periodeBerjalan ? \App\Support\Fmt::periode(\Carbon\Carbon::parse($periodeBerjalan)) : '-' }}</p>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Bulan</th><th>Jumlah Transaksi</th><th>Total Pembayaran</th><th>Status Rekap</th></tr>
                </thead>
                <tbody>
                @forelse ($rekap as $r)
                    <tr>
                        <td>{{ \App\Support\Fmt::periode($r->periode) }}</td>
                        <td>{{ $r->jumlah_transaksi }}</td>
                        <td>{{ \App\Support\Fmt::rp($r->total) }}</td>
                        <td>Tersedia</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="kosong">Data laporan belum tersedia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
