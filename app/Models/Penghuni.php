<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $fillable = ['user_id', 'kamar_id', 'nama', 'no_telp', 'tanggal_masuk', 'status_huni'];

    protected $casts = ['tanggal_masuk' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
}
