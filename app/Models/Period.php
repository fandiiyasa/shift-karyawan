<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    protected $fillable = ['bulan', 'tahun', 'status'];

    public function requests()
    {
        return $this->hasMany(Request::class);
    }

    public function entries()
    {
        return $this->hasMany(Entry::class);
    }

    public function gcDates()
    {
        return $this->hasMany(GcDate::class);
    }

    public function daysInMonth(): int
    {
        return \Carbon\Carbon::createFromDate($this->tahun, $this->bulan, 1)->daysInMonth;
    }

    public function label(): string
    {
        return self::labelFor($this->bulan, $this->tahun);
    }

    public static function labelFor(int $bulan, int $tahun): string
    {
        $bulanNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $bulanNames[$bulan].' '.$tahun;
    }
}
