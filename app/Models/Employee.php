<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'nik',
        'nama',
        'kelompok',
        'gender',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    /**
     * Scope: urutkan berdasarkan kelompok (SM > Karyawan > Kasir) lalu urutan.
     * Pakai CASE WHEN agar kompatibel SQLite & MySQL.
     */
    public function scopeOrdered($query)
    {
        return $query
            ->orderByRaw("CASE kelompok WHEN 'Store Manager' THEN 1 WHEN 'Karyawan' THEN 2 WHEN 'Kasir' THEN 3 ELSE 999 END")
            ->orderBy('urutan');
    }
}
