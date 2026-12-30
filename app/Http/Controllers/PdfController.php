<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Models\Employee;
use App\Models\Entry;
use App\Services\RecapService;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function download(Period $period)
    {
        $employees = Employee::where('aktif', true)->ordered()->get();

        $daysInMonth = $period->daysInMonth();
        $days = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($period->tahun, $period->bulan, $day);
            $days[$day] = [
                'day' => $day,
                'name' => $this->dayName($date->dayOfWeek),
            ];
        }

        $entries = Entry::where('period_id', $period->id)
            ->get()
            ->keyBy(fn($e) => $e->employee_id . '-' . Carbon::parse($e->tanggal)->day);

        $recapService = app(RecapService::class);
        $recaps = $recapService->getAllRecaps($period);

        $data = [
            'period' => $period,
            'employees' => $employees,
            'days' => $days,
            'entries' => $entries,
            'recaps' => $recaps,
        ];

        $pdf = Pdf::loadView('pdf.jadwal', $data);
        $pdf->setPaper('a3', 'landscape');

        return $pdf->download('Jadwal-' . $period->label() . '.pdf');
    }

    private function dayName(int $dow): string
    {
        $names = ['mgg', 'sen', 'sel', 'rab', 'kam', 'jum', 'sab'];
        return $names[$dow];
    }
}
