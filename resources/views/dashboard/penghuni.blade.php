@extends('layouts.app')
@section('title', 'Informasi Saya')

@section('content')
    <h1 class="page-title">Informasi Saya</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    @if (! $penghuni)
        <div class="panel">
            <h2>Data hunian belum tersedia</h2>
            <p class="sub">Akun Anda belum dihubungkan dengan data penghuni. Silakan hubungi pengelola kost.</p>
        </div>
    @else
        <div class="stats three">
            <div class="stat">
                <div class="lbl">Kamar Anda</div>
                <div class="val">{{ $penghuni->kamar?->nomor_kamar ?? '-' }}</div>
                <div class="note">Tipe {{ $penghuni->kamar?->tipe_kamar ?? '-' }}</div>
            </div>
            <div class="stat">
                <div class="lbl">Status Kamar</div>
                <div class="val">{{ $penghuni->kamar?->status_kamar ?? '-' }}</div>
                <div class="note">{{ $penghuni->status_huni }}</div>
            </div>
            <div class="stat amber">
                <div class="lbl">Tagihan Bulan Ini</div>
                <div class="val">{{ $tagihan ? \App\Support\Fmt::rp($tagihan->jumlah_bayar) : '-' }}</div>
                <div class="note">{{ $tagihan ? \App\Support\Fmt::periode($tagihan->periode) : 'Belum ada tagihan' }}</div>
            </div>
        </div>

        <div class="grid-2" style="grid-template-columns: 1.3fr 1fr">
            <div class="panel">
                <h2>Informasi Kamar</h2>
                <ul class="info-list">
                    <li>Nomor kamar: {{ $penghuni->kamar?->nomor_kamar ?? '-' }}</li>
                    <li>Tipe kamar: {{ $penghuni->kamar?->tipe_kamar ?? '-' }}</li>
                    <li>Harga per bulan: {{ $penghuni->kamar ? \App\Support\Fmt::rp($penghuni->kamar->harga_sewa) : '-' }}</li>
                    <li>Status hunian: {{ $penghuni->kamar?->status_kamar ?? '-' }}</li>
                </ul>
            </div>

            <div class="panel">
                <h2>Pembayaran Terakhir</h2>
                @if ($terakhir)
                    <p class="sub" style="margin-top:14px">{{ \App\Support\Fmt::periode($terakhir->periode) }}</p>
                    <div class="big-money" style="margin-bottom:0">{{ \App\Support\Fmt::rp($terakhir->jumlah_bayar) }}</div>
                    <span class="pill-wide">LUNAS</span>
                @else
                    <p class="sub" style="margin-top:14px">Belum ada pembayaran yang tercatat.</p>
                @endif
            </div>
        </div>
    @endif
@endsection
