<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'matakuliah_id',
        'tahun_ajaran',
        'semester',
        'nilai_angka',
        'nilai_huruf'
    ];

    // Transaksi dimiliki satu mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    // Transaksi merujuk ke satu mata kuliah
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class);
    }

    // Konversi nilai angka menjadi nilai huruf
    public static function konversiHuruf($angka): ?string
    {
        if ($angka === null || $angka === '') {
            return null;
        }

        return match (true) {
            $angka >= 85 => 'A',
            $angka >= 75 => 'B',
            $angka >= 65 => 'C',
            $angka >= 50 => 'D',
            default => 'E',
        };
    }
}
