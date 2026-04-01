<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perawat extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'nama_perawat',
        'username',
        'password',
        'lama_kerja',
        'senioritas',
        'sisa_cuti'
    ];

    public function jadwals()
    {
        return $this->belongsToMany(Jadwal::class, 'jadwal_perawat', 'perawat_id', 'jadwal_id')
            ->withPivot('bangsal_id', 'cuti', 'kepala');
    }

    public function sertifikasis()
    {
        return $this->belongsToMany(Sertifikasi::class, 'sertifikasi_perawat', 'perawat_id', 'sertifikasi_id');
    }
}
