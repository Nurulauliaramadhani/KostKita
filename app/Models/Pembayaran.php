<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = ['penghuni_id', 'periode', 'tanggal_bayar', 'jumlah_bayar', 'status_pembayaran'];

    protected $casts = [
        'periode' => 'date',
        'tanggal_bayar' => 'date',
    ];

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }
}
