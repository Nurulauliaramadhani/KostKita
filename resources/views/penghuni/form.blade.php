@extends('layouts.app')
@section('title', $penghuni->exists ? 'Edit Penghuni' : 'Tambah Penghuni')

@section('content')
    <h1 class="page-title">{{ $penghuni->exists ? 'Detail / Edit Penghuni' : 'Tambah Penghuni' }}</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    <div class="panel">
        <form method="POST" class="form"
              action="{{ $penghuni->exists ? route('penghuni.update', $penghuni) : route('penghuni.store') }}">
            @csrf
            @if ($penghuni->exists) @method('PUT') @endif

            <div class="field">
                <label for="nama">Nama Penghuni</label>
                <input id="nama" name="nama" value="{{ old('nama', $penghuni->nama) }}" required>
                @error('nama') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="no_telp">Kontak (No. HP)</label>
                <input id="no_telp" name="no_telp" value="{{ old('no_telp', $penghuni->no_telp) }}" required>
                @error('no_telp') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="kamar_id">Kamar</label>
                @php $kid = old('kamar_id', $penghuni->kamar_id); @endphp
                <select id="kamar_id" name="kamar_id">
                    <option value="">— Belum ditentukan —</option>
                    @foreach ($kamars as $k)
                        <option value="{{ $k->id }}" @selected((string) $kid === (string) $k->id)>
                            {{ $k->nomor_kamar }} · {{ $k->tipe_kamar }} · {{ $k->status_kamar }}
                        </option>
                    @endforeach
                </select>
                @error('kamar_id') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="tanggal_masuk">Mulai Menempati</label>
                <input id="tanggal_masuk" type="date" name="tanggal_masuk"
                       value="{{ old('tanggal_masuk', optional($penghuni->tanggal_masuk)->format('Y-m-d')) }}" required>
                @error('tanggal_masuk') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="status_huni">Status Hunian</label>
                @php $sh = old('status_huni', $penghuni->status_huni); @endphp
                <select id="status_huni" name="status_huni">
                    <option value="Aktif" @selected($sh === 'Aktif')>Aktif</option>
                    <option value="Keluar" @selected($sh === 'Keluar')>Keluar</option>
                </select>
                @error('status_huni') <div class="err">{{ $message }}</div> @enderror
            </div>

            @unless ($penghuni->exists)
                <hr class="divider">
                <p class="sub" style="font-size:12px;color:var(--muted)">Opsional — isi untuk membuatkan akun login penghuni.</p>
                <div class="field">
                    <label for="email">Email Akun</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com">
                    @error('email') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="password">Kata Sandi Awal</label>
                    <input id="password" type="password" name="password" placeholder="minimal 8 karakter, huruf dan angka" autocomplete="new-password">
                    @error('password') <div class="err">{{ $message }}</div> @enderror
                </div>
            @endunless

            <div class="form-actions">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ route('penghuni.index') }}" class="btn ghost">Batal</a>
            </div>
        </form>

        @if ($penghuni->exists)
            <hr class="divider">
            <form method="POST" action="{{ route('penghuni.destroy', $penghuni) }}"
                  onsubmit="return confirm('Hapus data penghuni {{ addslashes($penghuni->nama) }}? Riwayat pembayarannya ikut terhapus.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn danger">Hapus Penghuni</button>
            </form>
        @endif
    </div>
@endsection
