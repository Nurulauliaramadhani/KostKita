<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $fillable = ['nomor_kamar', 'tipe_kamar', 'harga_sewa', 'status_kamar'];

    public function penghunis()
    {
        return $this->hasMany(Penghuni::class);
    }

    public function penghuniAktif()
    {
        return $this->hasOne(Penghuni::class)->where('status_huni', 'Aktif');
    }
}
