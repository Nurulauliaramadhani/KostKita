@extends('layouts.app')
@section('title', 'Riwayat Pembayaran')

@section('content')
    <h1 class="page-title">Riwayat Pembayaran</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    <div class="panel">
        <h2>Riwayat Pembayaran Saya</h2>
        <p class="sub">Periksa catatan pembayaran yang tersimpan di sistem.</p>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Periode</th><th>Tanggal Bayar</th><th>Jumlah</th><th>Status</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                @forelse ($pembayarans as $p)
                    <tr>
                        <td>{{ \App\Support\Fmt::periode($p->periode) }}</td>
                        <td>{{ \App\Support\Fmt::tanggal($p->tanggal_bayar, 'Belum dibayar') }}</td>
                        <td>{{ \App\Support\Fmt::rp($p->jumlah_bayar) }}</td>
                        <td><span class="badge {{ \App\Support\Fmt::badge($p->status_pembayaran) }}">{{ $p->status_pembayaran }}</span></td>
                        <td>{{ $p->status_pembayaran === 'Lunas' ? 'Tercatat' : 'Perlu diperiksa' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Riwayat pembayaran belum tersedia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
