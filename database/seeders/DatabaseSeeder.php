<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Akun ----
        User::create([
            'name' => 'Admin KostKita',
            'email' => 'admin@kostkita.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // ---- 24 kamar (blok A-D, masing-masing 6 kamar) ----
        $blok = [
            'A' => ['Standar', 700000],
            'B' => ['Deluxe', 1000000],
            'C' => ['Standar', 800000],
            'D' => ['Standar', 700000],
        ];
        $terisi = ['A-01', 'A-03', 'A-04', 'A-05', 'B-02', 'B-03', 'B-04', 'B-05',
                   'C-01', 'C-02', 'C-03', 'C-04', 'C-05', 'D-01', 'D-02', 'D-03', 'D-04', 'D-05'];
        $booking = ['B-01'];

        $kamar = [];
        foreach ($blok as $huruf => [$tipe, $harga]) {
            for ($i = 1; $i <= 6; $i++) {
                $nomor = sprintf('%s-%02d', $huruf, $i);
                $kamar[$nomor] = Kamar::create([
                    'nomor_kamar' => $nomor,
                    'tipe_kamar' => $tipe,
                    'harga_sewa' => $harga,
                    'status_kamar' => in_array($nomor, $terisi) ? 'Terisi'
                        : (in_array($nomor, $booking) ? 'Booking' : 'Kosong'),
                ]);
            }
        }

        // ---- Penghuni contoh (sesuai mockup) ----
        $data = [
            ['Andi Saputra', 'andi@kostkita.test', '08xx-xxxx-1234', 'A-01', '2026-09-01'],
            ['Siti Rahma',   'siti@kostkita.test', '08xx-xxxx-5678', 'B-02', '2026-09-05'],
            ['Rina Putri',   'rina@kostkita.test', '08xx-xxxx-9012', 'C-01', '2026-09-10'],
            ['Budi Santoso', 'budi@kostkita.test', '08xx-xxxx-3456', 'A-03', '2026-09-12'],
        ];

        $penghuni = [];
        foreach ($data as [$nama, $email, $telp, $nomor, $masuk]) {
            $user = User::create(['name' => $nama, 'email' => $email, 'password' => 'password', 'role' => 'penghuni']);
            $penghuni[$nama] = Penghuni::create([
                'user_id' => $user->id,
                'kamar_id' => $kamar[$nomor]->id,
                'nama' => $nama,
                'no_telp' => $telp,
                'tanggal_masuk' => $masuk,
                'status_huni' => 'Aktif',
            ]);
        }

        // ---- Pembayaran contoh: [penghuni, periode, tanggal bayar|null, jumlah, status] ----
        $bayar = [
            ['Andi Saputra', '2026-06-01', null,         700000, 'Belum Lunas'],
            ['Andi Saputra', '2026-07-01', '2026-07-03', 700000, 'Lunas'],
            ['Andi Saputra', '2026-08-01', '2026-08-02', 700000, 'Lunas'],
            ['Andi Saputra', '2026-09-01', '2026-09-01', 700000, 'Lunas'],
            ['Andi Saputra', '2026-10-01', '2026-10-01', 700000, 'Lunas'],

            ['Siti Rahma', '2026-08-01', null,         1000000, 'Belum Lunas'],
            ['Siti Rahma', '2026-09-01', '2026-09-05', 1000000, 'Lunas'],
            ['Siti Rahma', '2026-10-01', null,         1000000, 'Belum Lunas'],

            ['Rina Putri', '2026-08-01', '2026-08-10', 800000, 'Lunas'],
            ['Rina Putri', '2026-09-01', '2026-09-10', 800000, 'Lunas'],
            ['Rina Putri', '2026-10-01', '2026-10-10', 800000, 'Lunas'],

            ['Budi Santoso', '2026-09-01', '2026-09-12', 700000, 'Lunas'],
            ['Budi Santoso', '2026-10-01', null,         700000, 'Belum Lunas'],
        ];

        foreach ($bayar as [$nama, $periode, $tgl, $jumlah, $status]) {
            Pembayaran::create([
                'penghuni_id' => $penghuni[$nama]->id,
                'periode' => $periode,
                'tanggal_bayar' => $tgl,
                'jumlah_bayar' => $jumlah,
                'status_pembayaran' => $status,
            ]);
        }
    }
}
