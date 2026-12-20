<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $fillable = [
        'nidn',
        'nama_dosen'
    ];

    // Satu dosen mengampu banyak mata kuliah
    public function matakuliahs()
    {
        return $this->hasMany(Matakuliah::class);
    }
}
