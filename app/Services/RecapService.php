<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Period;

/**
 * Service untuk hitung rekap jadwal
 */
class RecapService
{
    public function getRecap(Period $period, Employee $employee): array
    {
        $entries = $period->entries()->where('employee_id', $employee->id)->get();

        $m = $entries->where('type', 'm')->count();
        $c = $entries->where('type', 'c')->count();
        $off = $entries->where('type', 'off')->count();
        $cuti = $entries->where('type', 'cuti')->count();
        $hk = $m + $c;

        return [
            'M' => $m,
            'C' => $c,
            'OFF' => $off,
            'CUTI' => $cuti,
            'HK' => $hk,
        ];
    }

    public function getAllRecaps(Period $period): array
    {
        $employees = $period->entries()->with('employee')->get()->pluck('employee')->unique('id');
        $recaps = [];

        foreach ($employees as $employee) {
            $recaps[$employee->id] = $this->getRecap($period, $employee);
        }

        return $recaps;
    }
}
