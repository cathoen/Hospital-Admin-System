<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'tanggal',
        'shift'
    ];

    public function perawats()
    {
        return $this->belongsToMany(Perawat::class, 'jadwal_perawat', 'jadwal_id', 'perawat_id')
            ->withPivot('bangsal_id', 'cuti', 'kepala');
    }

    public function bangsal()
    {
        return $this->belongsTo(Bangsal::class);
    }
}
