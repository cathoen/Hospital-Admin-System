<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sertifikasi extends Model
{
    use HasFactory, HasUuids;

    public function perawats() {
        $this->belongsToMany(Perawat::class, 'sertifikasi_perawat', 'sertifikasi_id', 'perawat_id');
    }
}
