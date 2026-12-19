@extends('layouts.app')
@section('title', $kamar->exists ? 'Edit Kamar' : 'Tambah Kamar')

@section('content')
    <h1 class="page-title">{{ $kamar->exists ? 'Detail / Edit Kamar' : 'Tambah Kamar' }}</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    <div class="panel">
        <form method="POST" class="form"
              action="{{ $kamar->exists ? route('kamar.update', $kamar) : route('kamar.store') }}">
            @csrf
            @if ($kamar->exists) @method('PUT') @endif

            <div class="field">
                <label for="nomor_kamar">Nomor Kamar</label>
                <input id="nomor_kamar" name="nomor_kamar" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" placeholder="contoh: A-01" required>
                @error('nomor_kamar') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="tipe_kamar">Tipe Kamar</label>
                <input id="tipe_kamar" name="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" placeholder="contoh: Standar / Deluxe" required>
                @error('tipe_kamar') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="harga_sewa">Harga per Bulan (Rp)</label>
                <input id="harga_sewa" type="number" min="0" step="1000" name="harga_sewa" value="{{ old('harga_sewa', $kamar->harga_sewa) }}" required>
                @error('harga_sewa') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="status_kamar">Status Kamar</label>
                @php $st = old('status_kamar', $kamar->status_kamar); @endphp
                <select id="status_kamar" name="status_kamar">
                    <option value="Kosong" @selected($st === 'Kosong')>Kosong</option>
                    <option value="Terisi" @selected($st === 'Terisi')>Terisi</option>
                    <option value="Booking" @selected($st === 'Booking')>Booking (dalam proses)</option>
                </select>
                @error('status_kamar') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ route('kamar.index') }}" class="btn ghost">Batal</a>
            </div>
        </form>

        @if ($kamar->exists)
            <hr class="divider">
            <form method="POST" action="{{ route('kamar.destroy', $kamar) }}"
                  onsubmit="return confirm('Hapus kamar {{ $kamar->nomor_kamar }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn danger">Hapus Kamar</button>
            </form>
        @endif
    </div>
@endsection
