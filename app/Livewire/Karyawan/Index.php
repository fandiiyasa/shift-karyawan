<?php

namespace App\Livewire\Karyawan;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Employee;

class Index extends Component
{
    public $employees;
    public $search = '';
    public $filterKelompok = '';

    public function mount()
    {
        $this->loadEmployees();
    }

    public function loadEmployees()
    {
        $query = Employee::query()->ordered();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('nik', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterKelompok) {
            $query->where('kelompok', $this->filterKelompok);
        }

        $this->employees = $query->get();
    }

    public function updatedSearch()
    {
        $this->loadEmployees();
    }

    public function updatedFilterKelompok()
    {
        $this->loadEmployees();
    }

    public function toggleAktif($id)
    {
        $employee = Employee::find($id);
        $employee->aktif = !$employee->aktif;
        $employee->save();
        $this->loadEmployees();
        session()->flash('message', 'Status karyawan berhasil diubah.');
    }

    public function delete($id)
    {
        Employee::destroy($id);
        $this->loadEmployees();
        session()->flash('message', 'Karyawan berhasil dihapus.');
    }

    #[Layout('components.layouts.authenticated')]
    public function render()
    {
        return view('livewire.karyawan.index');
    }
}
