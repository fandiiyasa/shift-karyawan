<?php

namespace App\Livewire\Karyawan;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Employee;

class Form extends Component
{
    public $employee;
    public $nik = '';
    public $nama = '';
    public $kelompok = 'Karyawan';
    public $gender = 'L';
    public $urutan = 1;
    public $aktif = true;

    protected $rules = [
        'nik' => 'required|unique:employees,nik',
        'nama' => 'required|min:3',
        'kelompok' => 'required|in:Store Manager,Karyawan,Kasir',
        'gender' => 'required|in:L,P',
        'urutan' => 'required|integer|min:1',
        'aktif' => 'boolean',
    ];

    protected $messages = [
        'nik.required' => 'NIK harus diisi.',
        'nik.unique' => 'NIK sudah digunakan.',
        'nama.required' => 'Nama harus diisi.',
        'nama.min' => 'Nama minimal 3 karakter.',
        'kelompok.required' => 'Kelompok harus dipilih.',
        'gender.required' => 'Jenis kelamin harus dipilih.',
        'urutan.required' => 'Urutan harus diisi.',
        'urutan.integer' => 'Urutan harus berupa angka.',
        'urutan.min' => 'Urutan minimal 1.',
    ];

    public function mount($employee = null)
    {
        if ($employee) {
            $this->employee = Employee::findOrFail($employee);
            $this->nik = $this->employee->nik;
            $this->nama = $this->employee->nama;
            $this->kelompok = $this->employee->kelompok;
            $this->gender = $this->employee->gender;
            $this->urutan = $this->employee->urutan;
            $this->aktif = $this->employee->aktif;
        } else {
            // Auto urutan untuk karyawan baru
            $this->urutan = Employee::max('urutan') + 1;
        }
    }

    public function save()
    {
        // Update validation untuk edit
        if ($this->employee) {
            $this->rules['nik'] = 'required|unique:employees,nik,' . $this->employee->id;
        }

        $this->validate();

        if ($this->employee) {
            $this->employee->update([
                'nik' => $this->nik,
                'nama' => $this->nama,
                'kelompok' => $this->kelompok,
                'gender' => $this->gender,
                'urutan' => $this->urutan,
                'aktif' => $this->aktif,
            ]);
            session()->flash('message', 'Karyawan berhasil diperbarui.');
        } else {
            Employee::create([
                'nik' => $this->nik,
                'nama' => $this->nama,
                'kelompok' => $this->kelompok,
                'gender' => $this->gender,
                'urutan' => $this->urutan,
                'aktif' => $this->aktif,
            ]);
            session()->flash('message', 'Karyawan berhasil ditambahkan.');
        }

        return redirect()->route('karyawan.index');
    }

    #[Layout('components.layouts.authenticated')]
    public function render()
    {
        return view('livewire.karyawan.form');
    }
}
