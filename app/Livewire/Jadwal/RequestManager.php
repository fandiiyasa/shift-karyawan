<?php

namespace App\Livewire\Jadwal;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Period;
use App\Models\Employee;
use App\Models\Request;
use App\Models\Leave;
use Carbon\Carbon;

class RequestManager extends Component
{
    public Period $period;
    public $employees;
    public $requests;
    public $leaves;
    
    // Form request
    public $selectedEmployee = '';
    public $tanggal = '';
    public $jenis = 'off';
    
    // Form cuti
    public $selectedEmployeeCuti = '';
    public $tanggalCuti = '';

    public function mount(Period $period)
    {
        $this->period = $period;
        $this->loadData();
    }

    public function loadData()
    {
        $this->employees = Employee::where('aktif', true)
            ->ordered()
            ->get();

        $this->requests = Request::where('period_id', $this->period->id)
            ->with('employee')
            ->orderBy('tanggal')
            ->get();

        $this->leaves = Leave::whereYear('tanggal', $this->period->tahun)
            ->whereMonth('tanggal', $this->period->bulan)
            ->with('employee')
            ->orderBy('tanggal')
            ->get();
    }

    public function getRequestCount($employeeId)
    {
        return Request::where('period_id', $this->period->id)
            ->where('employee_id', $employeeId)
            ->count();
    }

    public function addRequest()
    {
        $this->validate([
            'selectedEmployee' => 'required|exists:employees,id',
            'tanggal' => 'required|date',
            'jenis' => 'required|in:off,m,c',
        ]);

        // Cek kuota
        $count = $this->getRequestCount($this->selectedEmployee);
        if ($count >= 3) {
            session()->flash('error', 'Karyawan sudah mencapai maksimal 3 request.');
            return;
        }

        // Cek duplikat tanggal
        $exists = Request::where('period_id', $this->period->id)
            ->where('employee_id', $this->selectedEmployee)
            ->whereDate('tanggal', $this->tanggal)
            ->exists();

        if ($exists) {
            session()->flash('error', 'Request untuk tanggal ini sudah ada.');
            return;
        }

        Request::create([
            'period_id' => $this->period->id,
            'employee_id' => $this->selectedEmployee,
            'tanggal' => $this->tanggal,
            'jenis' => $this->jenis,
        ]);

        $this->reset(['selectedEmployee', 'tanggal', 'jenis']);
        $this->jenis = 'off';
        $this->loadData();
        session()->flash('message', 'Request berhasil ditambahkan.');
    }

    public function deleteRequest($id)
    {
        Request::destroy($id);
        $this->loadData();
        session()->flash('message', 'Request berhasil dihapus.');
    }

    public function addLeave()
    {
        $this->validate([
            'selectedEmployeeCuti' => 'required|exists:employees,id',
            'tanggalCuti' => 'required|date',
        ]);

        // Cek duplikat
        $exists = Leave::where('employee_id', $this->selectedEmployeeCuti)
            ->whereDate('tanggal', $this->tanggalCuti)
            ->exists();

        if ($exists) {
            session()->flash('error', 'Cuti untuk tanggal ini sudah ada.');
            return;
        }

        Leave::create([
            'employee_id' => $this->selectedEmployeeCuti,
            'tanggal' => $this->tanggalCuti,
        ]);

        $this->reset(['selectedEmployeeCuti', 'tanggalCuti']);
        $this->loadData();
        session()->flash('message', 'Cuti berhasil ditambahkan.');
    }

    public function deleteLeave($id)
    {
        Leave::destroy($id);
        $this->loadData();
        session()->flash('message', 'Cuti berhasil dihapus.');
    }

    #[Layout('components.layouts.authenticated')]
    public function render()
    {
        return view('livewire.jadwal.request-manager');
    }
}
