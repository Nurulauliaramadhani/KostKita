@extends('layouts.app')
@section('title', 'Data Kamar')

@section('content')
    <h1 class="page-title">Data Kamar</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    <div class="panel">
        <div class="toolbar">
            <a href="{{ route('kamar.create') }}" class="btn">+ Tambah Kamar</a>
            <form method="GET" class="search">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor kamar...">
            </form>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>No. Kamar</th><th>Tipe</th><th>Harga/Bulan</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($kamars as $k)
                    <tr>
                        <td>{{ $k->nomor_kamar }}</td>
                        <td>{{ $k->tipe_kamar }}</td>
                        <td>{{ \App\Support\Fmt::rp($k->harga_sewa) }}</td>
                        <td><span class="badge {{ \App\Support\Fmt::badge($k->status_kamar) }}">{{ $k->status_kamar }}</span></td>
                        <td class="aksi"><a href="{{ route('kamar.edit', $k) }}">Detail / Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Data kamar tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
