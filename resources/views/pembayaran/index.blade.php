@extends('layouts.app')
@section('title', 'Data Pembayaran')

@section('content')
    <h1 class="page-title">Data Pembayaran</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    <div class="panel">
        <div class="toolbar">
            <a href="{{ route('pembayaran.create') }}" class="btn">+ Catat Pembayaran</a>
            <form method="GET" class="search">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari transaksi...">
            </form>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Penghuni</th><th>Kamar</th><th>Periode</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($pembayarans as $p)
                    <tr>
                        <td>{{ $p->penghuni?->nama ?? '-' }}</td>
                        <td>{{ $p->penghuni?->kamar?->nomor_kamar ?? '-' }}</td>
                        <td>{{ \App\Support\Fmt::periode($p->periode) }}</td>
                        <td>{{ \App\Support\Fmt::rp($p->jumlah_bayar) }}</td>
                        <td><span class="badge {{ \App\Support\Fmt::badge($p->status_pembayaran) }}">{{ $p->status_pembayaran }}</span></td>
                        <td class="aksi"><a href="{{ route('pembayaran.edit', $p) }}">Detail / Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="kosong">Data pembayaran tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
