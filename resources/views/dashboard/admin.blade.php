@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <h1 class="page-title">Dashboard</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    <div class="stats">
        <div class="stat">
            <div class="lbl">Total Kamar</div>
            <div class="val">{{ $totalKamar }}</div>
            <div class="note">Unit terdata</div>
        </div>
        <div class="stat blue">
            <div class="lbl">Kamar Terisi</div>
            <div class="val">{{ $terisi }}</div>
            <div class="note">{{ $persen }}% kapasitas</div>
        </div>
        <div class="stat">
            <div class="lbl">Kamar Kosong</div>
            <div class="val">{{ $kosong }}</div>
            <div class="note">Siap ditempati</div>
        </div>
        <div class="stat amber">
            <div class="lbl">Belum Lunas</div>
            <div class="val">{{ $belumLunas }}</div>
            <div class="note">Pembayaran</div>
        </div>
    </div>

    <div class="grid-2">
        <div class="panel">
            <h2>Ringkasan Pembayaran</h2>
            <p class="sub">Total pembayaran tercatat</p>
            <div class="big-money">{{ \App\Support\Fmt::rp($totalBayar) }}</div>
            <div class="bars">
                @foreach ($bars as $b)
                    <div class="bar" style="height: {{ max(14, (int) round($b->total / $maks * 110)) }}px"
                         title="{{ \App\Support\Fmt::periode($b->periode) }}: {{ \App\Support\Fmt::rp($b->total) }}"></div>
                @endforeach
            </div>
        </div>

        <div class="panel">
            <h2>Aktivitas Terbaru</h2>
            <ul class="activity">
                @forelse ($aktivitas as $a)
                    <li>{{ $a }}</li>
                @empty
                    <li>Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
