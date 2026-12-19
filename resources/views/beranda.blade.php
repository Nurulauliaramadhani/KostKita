<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KostKita — Sistem Informasi Pengelolaan Kost</title>
    <link rel="stylesheet" href="{{ asset('css/kostkita.css') }}">
</head>
<body class="pub">
    <nav class="pub-nav">
        <a href="{{ route('beranda') }}" class="brand">KostKita</a>
        <div class="links">
            <a href="{{ route('beranda') }}">Beranda</a>
            <a href="#kamar">Informasi Kamar</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </nav>

    <div class="pub-body">
        <section class="hero">
            <div>
                <h1>Temukan Hunian Nyaman dan Kelola Kost Lebih Mudah</h1>
                <p>Informasi kamar, status hunian, dan pembayaran tersaji rapi dalam satu sistem.</p>
                <a href="#kamar" class="btn">Lihat Informasi Kamar</a>
            </div>
            <div class="hero-art">
                <svg viewBox="0 0 160 150" width="160" height="150" aria-hidden="true">
                    <polygon points="80,8 150,64 10,64" fill="#deb87c"/>
                    <rect x="22" y="64" width="116" height="78" fill="#d9e8e8"/>
                    <rect x="34" y="78" width="26" height="22" fill="#fff"/>
                    <rect x="100" y="78" width="26" height="22" fill="#fff"/>
                    <rect x="68" y="88" width="24" height="54" fill="#1f7a78"/>
                </svg>
            </div>
        </section>

        <h2 class="section-title" id="kamar">Informasi Kamar</h2>
        <div class="panel">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>No. Kamar</th><th>Tipe</th><th>Harga/Bulan</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($kamars as $k)
                        <tr>
                            <td>{{ $k->nomor_kamar }}</td>
                            <td>{{ $k->tipe_kamar }}</td>
                            <td>{{ \App\Support\Fmt::rp($k->harga_sewa) }}</td>
                            <td><span class="badge {{ \App\Support\Fmt::badge($k->status_kamar) }}">{{ $k->status_kamar }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="kosong">Data kamar belum tersedia.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
