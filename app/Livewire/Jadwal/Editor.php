<?php

namespace App\Livewire\Jadwal;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Period;
use App\Models\Employee;
use App\Models\Entry;
use App\Models\GcDate;
use App\Models\Leave;
use App\Services\ScheduleGenerator;
use App\Services\ScheduleValidator;
use App\Services\RecapService;
use Carbon\Carbon;

class Editor extends Component
{
    public Period $period;
    public $warnings = [];
    public $days = [];
    public $employees = [];
    public $recaps = [];
    public $gcDates = [];
    public $confirmGenerate = false;
    public $activeCell = null; // ['employee_id' => x, 'day' => y]

    public function mount(Period $period)
    {
        $this->period = $period;
        $this->buildDays();
        $this->loadData();
    }

    public function buildDays()
    {
        $daysInMonth = $this->period->daysInMonth();
        $this->days = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($this->period->tahun, $this->period->bulan, $day);
            $this->days[$day] = [
                'day' => $day,
                'name' => $this->dayName($date->dayOfWeek),
                'is_sunday' => $date->dayOfWeek === 0,
            ];
        }
    }

    private function dayName(int $dow): string
    {
        // Carbon: 0 = Sunday ... 6 = Saturday
        $names = ['mgg', 'sen', 'sel', 'rab', 'kam', 'jum', 'sab'];
        return $names[$dow];
    }

    public function loadData()
    {
        $this->employees = Employee::where('aktif', true)
            ->ordered()
            ->get();

        $this->gcDates = GcDate::where('period_id', $this->period->id)
            ->get()
            ->map(fn($g) => Carbon::parse($g->tanggal)->day)
            ->toArray();

        $entries = Entry::where('period_id', $this->period->id)
            ->get()
            ->keyBy(fn($e) => $e->employee_id . '-' . Carbon::parse($e->tanggal)->day);

        $this->entries = $entries;

        $recapService = app(RecapService::class);
        $this->recaps = $recapService->getAllRecaps($this->period);

        $validator = app(ScheduleValidator::class);
        $this->warnings = $validator->validate($this->period);
    }

    public $entries;

    public function generate()
    {
        $this->confirmGenerate = false;
        $generator = app(ScheduleGenerator::class);
        $generator->generate($this->period);
        $this->loadData();
        session()->flash('message', 'Jadwal berhasil digenerate.');
    }

    public function requestGenerate()
    {
        // Cek apakah sudah ada entries (minta konfirmasi)
        $hasEntries = Entry::where('period_id', $this->period->id)->exists();
        if ($hasEntries) {
            $this->confirmGenerate = true;
        } else {
            $this->generate();
        }
    }

    public function cancelGenerate()
    {
        $this->confirmGenerate = false;
    }

    public function openCell($employeeId, $day)
    {
        $this->activeCell = ['employee_id' => $employeeId, 'day' => $day];
    }

    public function closeCell()
    {
        $this->activeCell = null;
    }

    public function setCellType($employeeId, $day, $type)
    {
        if ($this->period->status === 'final') {
            return;
        }

        $date = Carbon::create($this->period->tahun, $this->period->bulan, $day);

        $entry = Entry::where('period_id', $this->period->id)
            ->where('employee_id', $employeeId)
            ->whereDate('tanggal', $date)
            ->first();

        if (!$entry) {
            $entry = Entry::create([
                'period_id' => $this->period->id,
                'employee_id' => $employeeId,
                'tanggal' => $date,
                'type' => $type,
                'is_request' => false,
                'task' => null,
            ]);
        } else {
            $entry->type = $type;
            // Jika ubah dari off, hapus ngosek
            if ($type !== 'off' && $entry->task === 'ngosek') {
                // keep task? no
            }
            $entry->save();
        }

        $this->activeCell = null;
        $this->loadData();
    }

    public function setCellTask($employeeId, $day, $task)
    {
        if ($this->period->status === 'final') {
            return;
        }

        $date = Carbon::create($this->period->tahun, $this->period->bulan, $day);

        $entry = Entry::where('period_id', $this->period->id)
            ->where('employee_id', $employeeId)
            ->whereDate('tanggal', $date)
            ->first();

        if ($entry) {
            $entry->task = $task === '' ? null : $task;
            $entry->save();
        }

        $this->activeCell = null;
        $this->loadData();
    }

    public function toggleGcDate($day)
    {
        $date = Carbon::create($this->period->tahun, $this->period->bulan, $day)->toDateString();
        $existing = GcDate::where('period_id', $this->period->id)->whereDate('tanggal', $date)->first();
        if ($existing) {
            $existing->delete();
        } else {
            GcDate::create(['period_id' => $this->period->id, 'tanggal' => $date]);
        }
        $this->loadData();
    }

    public function publish()
    {
        $this->period->status = 'final';
        $this->period->save();
        session()->flash('message', 'Jadwal ditetapkan sebagai final.');
        $this->loadData();
    }

    public function unpublish()
    {
        $this->period->status = 'draft';
        $this->period->save();
        $this->loadData();
    }

    public function getEntryFor($employeeId, $day)
    {
        return $this->entries[$employeeId . '-' . $day] ?? null;
    }

    #[Layout('components.layouts.authenticated')]
    public function render()
    {
        return view('livewire.jadwal.editor');
    }
}
