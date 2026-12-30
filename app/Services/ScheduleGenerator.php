<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Entry;
use App\Models\GcDate;
use App\Models\Leave;
use App\Models\Period;
use App\Models\Request;
use Carbon\Carbon;

/**
 * Service untuk generate jadwal shift otomatis
 */
class ScheduleGenerator
{
    public function generate(Period $period): void
    {
        $employees = Employee::where('aktif', true)->ordered()->get();
        $daysInMonth = $period->daysInMonth();
        $gcDates = GcDate::where('period_id', $period->id)->pluck('tanggal')->map(fn($d) => Carbon::parse($d)->day)->toArray();

        // Hapus entries lama (jika generate ulang)
        Entry::where('period_id', $period->id)->delete();

        foreach ($employees as $employee) {
            $entries = [];

            // 1. Isi cuti
            $leaves = Leave::where('employee_id', $employee->id)
                ->whereYear('tanggal', $period->tahun)
                ->whereMonth('tanggal', $period->bulan)
                ->get();

            foreach ($leaves as $leave) {
                $day = Carbon::parse($leave->tanggal)->day;
                $entries[$day] = ['type' => 'cuti', 'is_request' => false, 'task' => null];
            }

            // 2. Isi request
            $requests = Request::where('period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->get();

            foreach ($requests as $req) {
                $day = Carbon::parse($req->tanggal)->day;
                $type = $req->jenis === 'off' ? 'off' : $req->jenis;
                $entries[$day] = ['type' => $type, 'is_request' => true, 'task' => null];
            }

            // 3. Lengkapi 4 OFF (request libur sudah dihitung)
            $existingOffs = collect($entries)->where('type', 'off')->count();
            $needOffs = 4 - $existingOffs;

            $groupEmployeeIds = Employee::where('kelompok', $employee->kelompok)->pluck('id');

            if ($needOffs > 0) {
                // Hitung jumlah orang OFF per tanggal dalam kelompok (dari employee sebelumnya)
                $groupOffCounts = Entry::where('period_id', $period->id)
                    ->whereIn('employee_id', $groupEmployeeIds)
                    ->where('type', 'off')
                    ->get()
                    ->countBy(fn($e) => Carbon::parse($e->tanggal)->day)
                    ->toArray();

                // Target tanggal ideal, berjarak sekitar 7 hari
                $targets = [];
                for ($k = 1; $k <= $needOffs; $k++) {
                    $targets[] = (int) round($daysInMonth * $k / ($needOffs + 1));
                }

                $chosen = [];
                foreach ($targets as $target) {
                    $best = null;
                    $bestScore = PHP_INT_MAX;

                    // Cari dalam jendela ±5 hari, pilih tanggal dengan orang libur paling sedikit
                    for ($delta = 0; $delta <= 5; $delta++) {
                        foreach ($delta === 0 ? [0] : [-$delta, $delta] as $d) {
                            $day = $target + $d;
                            if ($day < 1 || $day > $daysInMonth) continue;
                            if (isset($entries[$day]) || in_array($day, $gcDates) || in_array($day, $chosen)) continue;
                            // jangan bersebelahan dengan OFF/cuti yang sudah ada atau baru dipilih
                            if (isset($entries[$day + 1]) && in_array($entries[$day + 1]['type'], ['off', 'cuti'])) continue;
                            if (isset($entries[$day - 1]) && in_array($entries[$day - 1]['type'], ['off', 'cuti'])) continue;
                            if (in_array($day + 1, $chosen) || in_array($day - 1, $chosen)) continue;

                            $score = ($groupOffCounts[$day] ?? 0) * 10 + $delta;
                            if ($score < $bestScore) {
                                $bestScore = $score;
                                $best = $day;
                            }
                        }
                    }

                    // Fallback: ambil tanggal bebas mana pun dengan OFF paling sedikit
                    if ($best === null) {
                        for ($day = 1; $day <= $daysInMonth; $day++) {
                            if (isset($entries[$day]) || in_array($day, $gcDates) || in_array($day, $chosen)) continue;
                            $score = ($groupOffCounts[$day] ?? 0) * 100;
                            if ($score < $bestScore) {
                                $bestScore = $score;
                                $best = $day;
                            }
                        }
                    }

                    if ($best !== null) {
                        $chosen[] = $best;
                        $entries[$best] = ['type' => 'off', 'is_request' => false, 'task' => null];
                        $groupOffCounts[$best] = ($groupOffCounts[$best] ?? 0) + 1;
                    }
                }
            }

            // 4. Atur shift sebelum OFF dan set ngosek
            foreach ($entries as $day => $entry) {
                if ($entry['type'] === 'off') {
                    $prevDay = $day - 1;
                    if ($prevDay >= 1 && !isset($entries[$prevDay])) {
                        // Set shift sebelum OFF
                        if ($employee->gender === 'P') {
                            $entries[$prevDay] = ['type' => 'm', 'is_request' => false, 'task' => 'ngosek'];
                        } else {
                            // Laki-laki bisa m atau c, default m
                            $entries[$prevDay] = ['type' => 'm', 'is_request' => false, 'task' => 'ngosek'];
                        }
                    } elseif ($prevDay >= 1 && isset($entries[$prevDay]) && $entries[$prevDay]['type'] !== 'cuti' && $entries[$prevDay]['type'] !== 'off') {
                        // Jika sudah ada entry, tambahkan ngosek
                        // Untuk perempuan, pastikan m
                        if ($employee->gender === 'P' && $entries[$prevDay]['type'] === 'c') {
                            $entries[$prevDay]['type'] = 'm';
                        }
                        $entries[$prevDay]['task'] = 'ngosek';
                    }
                }
            }

            // 5. Isi sisa hari dengan m/c seimbang per tanggal dan kelompok
            $groupShiftCounts = [];
            Entry::where('period_id', $period->id)
                ->whereIn('employee_id', $groupEmployeeIds)
                ->whereIn('type', ['m', 'c'])
                ->get()
                ->each(function ($e) use (&$groupShiftCounts) {
                    $d = Carbon::parse($e->tanggal)->day;
                    $groupShiftCounts[$d][$e->type] = ($groupShiftCounts[$d][$e->type] ?? 0) + 1;
                });

            // Masukkan m/c yang sudah ditentukan di langkah sebelumnya (request, ngosek)
            foreach ($entries as $day => $entry) {
                if (in_array($entry['type'], ['m', 'c'])) {
                    $groupShiftCounts[$day][$entry['type']] = ($groupShiftCounts[$day][$entry['type']] ?? 0) + 1;
                }
            }

            $mCount = 0;
            $cCount = 0;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                if (!isset($entries[$day])) {
                    $gm = $groupShiftCounts[$day]['m'] ?? 0;
                    $gc = $groupShiftCounts[$day]['c'] ?? 0;

                    if ($gm < $gc) {
                        $shift = 'm';
                    } elseif ($gc < $gm) {
                        $shift = 'c';
                    } else {
                        $shift = $mCount <= $cCount ? 'm' : 'c';
                    }

                    $entries[$day] = ['type' => $shift, 'is_request' => false, 'task' => null];
                    $groupShiftCounts[$day][$shift] = ($groupShiftCounts[$day][$shift] ?? 0) + 1;
                    $shift === 'm' ? $mCount++ : $cCount++;
                }
            }

            // 6. Set task GC untuk tanggal GC
            foreach ($gcDates as $gcDay) {
                if (isset($entries[$gcDay]) && in_array($entries[$gcDay]['type'], ['m', 'c'])) {
                    $entries[$gcDay]['task'] = 'gc';
                }
            }

            // Simpan entries
            foreach ($entries as $day => $data) {
                Entry::create([
                    'period_id' => $period->id,
                    'employee_id' => $employee->id,
                    'tanggal' => Carbon::create($period->tahun, $period->bulan, $day),
                    'type' => $data['type'],
                    'is_request' => $data['is_request'],
                    'task' => $data['task'],
                ]);
            }
        }
    }
}
