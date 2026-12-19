<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — KostKita</title>
    <link rel="stylesheet" href="{{ asset('css/kostkita.css') }}">
</head>
<body>
<div class="login">
    <div class="login-left">
        <h1>KostKita</h1>
        <p>Kelola kost dengan praktis dan teratur.</p>
    </div>
    <div class="login-right">
        <div class="login-card">
            <h2>Verifikasi Akun</h2>
            <p class="sub">Masukkan kode yang dikirim ke email Anda.</p>

            <form method="POST" action="{{ route('otp.proses') }}">
                @csrf
                <div class="field">
                    <label for="kode">Kode Verifikasi (6 angka)</label>
                    <input id="kode" type="text" name="kode" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required autofocus>
                    @error('kode') <div class="err">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn block">Verifikasi</button>
            </form>

            <div class="foot">Belum memiliki akun? Hubungi pengelola kost.</div>
        </div>
    </div>
</div>
</body>
</html>
