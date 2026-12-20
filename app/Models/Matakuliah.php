<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $fillable = [
        'prodi_id',
        'dosen_id',
        'kode_mk',
        'nama_mk',
        'sks',
        'semester'
    ];

    // Mata kuliah dimiliki satu prodi
    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

    // Mata kuliah memiliki satu dosen pengampu
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}
