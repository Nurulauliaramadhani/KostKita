@extends('layouts.app')
@section('title', $pembayaran->exists ? 'Edit Pembayaran' : 'Catat Pembayaran')

@section('content')
    <h1 class="page-title">{{ $pembayaran->exists ? 'Detail / Edit Pembayaran' : 'Catat Pembayaran' }}</h1>
    <p class="page-sub">Kelola informasi kost dengan lebih mudah dan teratur.</p>

    <div class="panel">
        <form method="POST" class="form"
              action="{{ $pembayaran->exists ? route('pembayaran.update', $pembayaran) : route('pembayaran.store') }}">
            @csrf
            @if ($pembayaran->exists) @method('PUT') @endif

            <div class="field">
                <label for="penghuni_id">Penghuni</label>
                @php $pid = old('penghuni_id', $pembayaran->penghuni_id); @endphp
                <select id="penghuni_id" name="penghuni_id" required>
                    <option value="">— Pilih penghuni —</option>
                    @foreach ($penghunis as $h)
                        <option value="{{ $h->id }}" data-harga="{{ $h->kamar?->harga_sewa }}" @selected((string) $pid === (string) $h->id)>
                            {{ $h->nama }}{{ $h->kamar ? ' · ' . $h->kamar->nomor_kamar : '' }}
                        </option>
                    @endforeach
                </select>
                @error('penghuni_id') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="periode">Periode</label>
                <input id="periode" type="month" name="periode"
                       value="{{ old('periode', optional($pembayaran->periode)->format('Y-m')) }}" required>
                @error('periode') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="jumlah_bayar">Jumlah (Rp)</label>
                <input id="jumlah_bayar" type="number" min="0" step="1000" name="jumlah_bayar"
                       value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}" required>
                <div class="hint">Terisi otomatis dari harga kamar saat penghuni dipilih.</div>
                @error('jumlah_bayar') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="status_pembayaran">Status Pembayaran</label>
                @php $sp = old('status_pembayaran', $pembayaran->status_pembayaran); @endphp
                <select id="status_pembayaran" name="status_pembayaran">
                    <option value="Belum Lunas" @selected($sp === 'Belum Lunas')>Belum Lunas</option>
                    <option value="Lunas" @selected($sp === 'Lunas')>Lunas</option>
                </select>
                @error('status_pembayaran') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="tanggal_bayar">Tanggal Bayar</label>
                <input id="tanggal_bayar" type="date" name="tanggal_bayar"
                       value="{{ old('tanggal_bayar', optional($pembayaran->tanggal_bayar)->format('Y-m-d')) }}">
                <div class="hint">Jika status Lunas dan dikosongkan, otomatis diisi tanggal hari ini.</div>
                @error('tanggal_bayar') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ route('pembayaran.index') }}" class="btn ghost">Batal</a>
            </div>
        </form>

        @if ($pembayaran->exists)
            <hr class="divider">
            <form method="POST" action="{{ route('pembayaran.destroy', $pembayaran) }}"
                  onsubmit="return confirm('Hapus data pembayaran ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn danger">Hapus Pembayaran</button>
            </form>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    // Isi jumlah otomatis dari harga kamar saat penghuni dipilih (hanya jika jumlah masih kosong)
    document.getElementById('penghuni_id').addEventListener('change', function () {
        var harga = this.options[this.selectedIndex].dataset.harga;
        var jumlah = document.getElementById('jumlah_bayar');
        if (harga && !jumlah.value) { jumlah.value = harga; }
    });
</script>
@endpush
