<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — KostKita</title>
    <link rel="stylesheet" href="{{ asset('css/kostkita.css') }}">
</head>
<body>
@php
    $isAdmin = auth()->user()->isAdmin();
    $menu = $isAdmin ? [
        ['Dashboard', 'dashboard', 'dashboard'],
        ['Data Kamar', 'kamar.index', 'kamar.*'],
        ['Data Penghuni', 'penghuni.index', 'penghuni.*'],
        ['Pembayaran', 'pembayaran.index', 'pembayaran.*'],
        ['Laporan', 'laporan.index', 'laporan.*'],
        ['Pengaturan', null, null],
    ] : [
        ['Dashboard', 'dashboard', 'dashboard'],
        ['Pembayaran', 'pembayaran.index', 'pembayaran.*'],
    ];
@endphp
<div class="app">
    <header class="topbar">
        <div class="topbar-left">
            <a href="{{ route('dashboard') }}" class="brand">KostKita</a>
            <span class="tagline">Sistem Informasi Pengelolaan Kost</span>
        </div>
        <div class="topbar-right">
            <span class="role-pill">{{ $isAdmin ? 'Admin/Pemilik Kost' : 'Penghuni' }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-link">Keluar</button>
            </form>
        </div>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <div class="menu-label">MENU UTAMA</div>
            @foreach ($menu as [$label, $rute, $pola])
                @if ($rute)
                    @php $aktif = request()->routeIs($pola); @endphp
                    <a href="{{ route($rute) }}" class="menu-item {{ $aktif ? 'active' : '' }}">
                        <span class="ico">{{ $aktif ? '▣' : '○' }}</span> {{ $label }}
                    </a>
                @else
                    <span class="menu-item disabled" title="Belum tersedia"><span class="ico">○</span> {{ $label }}</span>
                @endif
            @endforeach
        </aside>

        <main class="content">
            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
