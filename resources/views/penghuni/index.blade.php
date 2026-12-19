@extends('layouts.app')
@section('title', 'Data Penghuni')

@section('content')
    <h1 class="page-title">Data Penghuni</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    <div class="panel">
        <div class="toolbar">
            <a href="{{ route('penghuni.create') }}" class="btn">+ Tambah Penghuni</a>
            <form method="GET" class="search">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama penghuni...">
            </form>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Nama Penghuni</th><th>No. Kamar</th><th>Kontak</th><th>Mulai Menempati</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($penghunis as $p)
                    <tr>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->kamar?->nomor_kamar ?? '-' }}</td>
                        <td>{{ $p->no_telp }}</td>
                        <td>{{ \App\Support\Fmt::tanggal($p->tanggal_masuk) }}</td>
                        <td class="aksi"><a href="{{ route('penghuni.edit', $p) }}">Detail / Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Data penghuni tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
