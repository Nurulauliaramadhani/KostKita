<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeamananTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role = 'penghuni'): User
    {
        return User::create(['name' => 'Uji', 'email' => 'uji@kostkita.test', 'password' => 'rahasia123', 'role' => $role]);
    }

    public function test_login_diblokir_setelah_lima_kali_salah(): void
    {
        $this->akun();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'uji@kostkita.test', 'password' => 'salah']);
        }
        $this->post('/login', ['email' => 'uji@kostkita.test', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_kata_sandi_benar_masih_memerlukan_otp(): void
    {
        config(['kostkita.otp' => true]);
        $this->akun();
        $this->post('/login', ['email' => 'uji@kostkita.test', 'password' => 'rahasia123'])
            ->assertRedirect('/verifikasi');
        $this->assertGuest();
    }

    public function test_sesi_lama_ditolak(): void
    {
        $user = $this->akun();
        $user->forceFill(['session_token' => 'token-baru'])->save();
        $this->actingAs($user)->withSession(['session_token' => 'token-lama'])
            ->get('/dashboard')->assertRedirect('/login');
    }

    public function test_penghuni_tidak_bisa_membuka_halaman_admin(): void
    {
        $user = $this->akun();
        $user->forceFill(['session_token' => 't'])->save();
        $this->actingAs($user)->withSession(['session_token' => 't'])
            ->get('/laporan')->assertForbidden();
    }
}
