<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Aktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAKS_COBA = 5;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $kunci = 'login:'.Str::lower($data['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_COBA)) {
            Aktivitas::catat('login_diblokir', $data['email']);

            return back()->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi dalam '
                .RateLimiter::availableIn($kunci).' detik.'])->onlyInput('email');
        }

        if (! Auth::validate($data)) {
            RateLimiter::hit($kunci, 60);
            Aktivitas::catat('login_gagal', $data['email']);

            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        RateLimiter::clear($kunci);
        $user = User::where('email', $data['email'])->firstOrFail();

        if (! config('kostkita.otp')) {
            return $this->masuk($request, $user);
        }

        // Batasi pengiriman kode agar tidak bisa diminta berulang-ulang
        $kirim = 'otp-kirim:'.$user->id;
        if (RateLimiter::tooManyAttempts($kirim, 3)) {
            return back()->withErrors(['email' => 'Terlalu sering meminta kode. Tunggu beberapa menit.']);
        }
        RateLimiter::hit($kirim, 600);

        $kode = (string) random_int(100000, 999999);
        $request->session()->put('otp', [
            'user_id' => $user->id,
            'hash' => Hash::make($kode),
            'kedaluwarsa' => now()->addMinutes(5)->timestamp,
            'coba' => 0,
        ]);

        Mail::raw("Kode masuk KostKita: {$kode}. Berlaku 5 menit. Jangan berikan kepada siapa pun.",
            fn ($m) => $m->to($user->email)->subject('Kode verifikasi KostKita'));

        return redirect()->route('otp.form');
    }

    public function showOtp(Request $request)
    {
        return $request->session()->has('otp') ? view('auth.otp') : redirect()->route('login');
    }

    public function verifikasiOtp(Request $request)
    {
        $request->validate(['kode' => ['required', 'digits:6']]);
        $otp = $request->session()->get('otp');

        if (! $otp || now()->timestamp > $otp['kedaluwarsa'] || $otp['coba'] >= self::MAKS_COBA) {
            $request->session()->forget('otp');

            return redirect()->route('login')->withErrors(['email' => 'Kode tidak berlaku lagi. Silakan masuk ulang.']);
        }

        if (! Hash::check($request->kode, $otp['hash'])) {
            $otp['coba']++;
            $request->session()->put('otp', $otp);
            Aktivitas::catat('otp_salah', null, $otp['user_id']);

            return back()->withErrors(['kode' => 'Kode verifikasi salah.']);
        }

        $request->session()->forget('otp');

        return $this->masuk($request, User::findOrFail($otp['user_id']));
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        $user->forceFill(['session_token' => null])->save();
        Aktivitas::catat('logout', $user->email, $user->id);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }

    /** Satu akun hanya aktif di satu perangkat: login baru mengakhiri sesi lama. */
    private function masuk(Request $request, User $user)
    {
        Auth::login($user);
        $request->session()->regenerate();

        $token = Str::random(64);
        $user->forceFill(['session_token' => $token])->save();
        $request->session()->put('session_token', $token);
        Aktivitas::catat('login_berhasil', $user->email, $user->id);

        return redirect()->intended(route('dashboard'));
    }
}
