<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $fillable = [
        'nama_prodi'
    ];

    // Satu prodi memiliki banyak mata kuliah
    public function matakuliahs()
    {
        return $this->hasMany(Matakuliah::class);
    }
}
