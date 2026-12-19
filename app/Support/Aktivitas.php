<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Aktivitas
{
    public static function catat(string $aksi, ?string $email = null, ?int $userId = null): void
    {
        DB::table('log_aktivitas')->insert([
            'user_id' => $userId,
            'email' => $email,
            'aksi' => $aksi,
            'ip' => request()->ip(),
            'perangkat' => substr((string) request()->userAgent(), 0, 255),
            'created_at' => now(),
        ]);
    }
}
