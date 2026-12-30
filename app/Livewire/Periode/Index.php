<?php

namespace App\Livewire\Periode;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Period;

class Index extends Component
{
    public $periods;
    public $bulan;
    public $tahun;

    public function mount()
    {
        $next = now()->addMonth();
        $this->bulan = $next->month;
        $this->tahun = $next->year;
        $this->loadPeriods();
    }

    public function loadPeriods()
    {
        $this->periods = Period::withCount(['entries'])
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();
    }

    public function createPeriod()
    {
        $this->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
        ]);

        $exists = Period::where('bulan', $this->bulan)->where('tahun', $this->tahun)->exists();
        if ($exists) {
            session()->flash('error', 'Periode ' . Period::labelFor($this->bulan, $this->tahun) . ' sudah ada.');
            return;
        }

        $period = Period::create([
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'status' => 'draft',
        ]);

        return redirect()->route('jadwal.editor', $period->id);
    }

    public function delete($id)
    {
        $period = Period::find($id);
        if ($period) {
            $period->delete();
            $this->loadPeriods();
            session()->flash('message', 'Periode berhasil dihapus.');
        }
    }

    public function toggleStatus($id)
    {
        $period = Period::find($id);
        $period->status = $period->status === 'draft' ? 'final' : 'draft';
        $period->save();
        $this->loadPeriods();
        session()->flash('message', 'Status periode berhasil diubah.');
    }

    #[Layout('components.layouts.authenticated')]
    public function render()
    {
        return view('livewire.periode.index');
    }
}
