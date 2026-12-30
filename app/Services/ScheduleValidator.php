<?php

namespace App\Services;

use App\Models\Entry;
use App\Models\GcDate;
use App\Models\Period;
use Carbon\Carbon;

/**
 * Service untuk validasi jadwal
 */
class ScheduleValidator
{
    public function validate(Period $period): array
    {
        $warnings = [];
        $employees = $period->entries()->with('employee')->get()->groupBy('employee_id');
        $gcDates = GcDate::where('period_id', $period->id)->pluck('tanggal')->map(fn($d) => Carbon::parse($d)->day)->toArray();

        foreach ($employees as $employeeId => $entries) {
            $employee = $entries->first()->employee;
            $entriesByDay = $entries->keyBy(fn($e) => Carbon::parse($e->tanggal)->day);

            // Validasi 4 OFF per employee
            $offCount = $entries->where('type', 'off')->count();
            if ($offCount != 4) {
                $warnings[] = "{$employee->nama} memiliki {$offCount} OFF (seharusnya 4)";
            }

            // Validasi tidak ada OFF di tanggal GC
            foreach ($gcDates as $gcDay) {
                if (isset($entriesByDay[$gcDay]) && $entriesByDay[$gcDay]->type === 'off') {
                    $warnings[] = "{$employee->nama} libur di tanggal GC ({$gcDay})";
                }
            }

            // Validasi ngosek sebelum OFF
            foreach ($entriesByDay as $day => $entry) {
                if ($entry->type === 'off') {
                    $prevDay = $day - 1;
                    if ($prevDay >= 1 && isset($entriesByDay[$prevDay])) {
                        $prevEntry = $entriesByDay[$prevDay];
                        if ($prevEntry->task !== 'ngosek') {
                            $warnings[] = "{$employee->nama} tidak ngosek sebelum libur tanggal {$day}";
                        }

                        // Validasi perempuan harus m sebelum OFF
                        if ($employee->gender === 'P' && $prevEntry->type !== 'm') {
                            $warnings[] = "{$employee->nama} (perempuan) tidak shift pagi sebelum libur tanggal {$day}";
                        }
                    }
                }
            }
        }

        return $warnings;
    }
}
