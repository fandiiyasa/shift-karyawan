<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Period;
use App\Models\Request;
use App\Models\Leave;
use App\Models\Entry;
use App\Models\GcDate;
use App\Models\User;
use App\Services\ScheduleGenerator;
use App\Services\RecapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected array $employees;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup user and employees
        $this->user = User::factory()->create([
            'email' => 'test@toko.com',
            'password' => bcrypt('password')
        ]);
        
        // Create employees: 1 SM, 5 Karyawan, 7 Kasir
        $this->employees = [
            'sm' => Employee::create([
                'nik' => 'SM001',
                'nama' => 'Budi Santoso',
                'kelompok' => 'Store Manager',
                'gender' => 'L',
                'urutan' => 1,
                'aktif' => true
            ]),
            'karyawan' => collect(range(1, 5))->map(fn($i) => 
                Employee::create([
                    'nik' => "K00{$i}",
                    'nama' => "Karyawan {$i}",
                    'kelompok' => 'Karyawan',
                    'gender' => $i % 2 === 0 ? 'L' : 'P',
                    'urutan' => $i,
                    'aktif' => true
                ])
            )->all(),
            'kasir' => collect(range(1, 7))->map(fn($i) => 
                Employee::create([
                    'nik' => "KS00{$i}",
                    'nama' => "Kasir {$i}",
                    'kelompok' => 'Kasir',
                    'gender' => $i % 2 === 0 ? 'L' : 'P',
                    'urutan' => $i,
                    'aktif' => true
                ])
            )->all(),
        ];
    }

    public function test_akses_tanpa_login_ditolak()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/');
        
        $response = $this->get('/karyawan');
        $response->assertRedirect('/');
        
        $response = $this->get('/periode');
        $response->assertRedirect('/');
    }

    public function test_request_ke_4_ditolak()
    {
        $this->actingAs($this->user);
        
        $period = Period::create([
            'bulan' => 2,
            'tahun' => 2026,
            'status' => 'draft'
        ]);
        
        $employee = $this->employees['karyawan'][0];
        
        $component = \Livewire\Livewire::test(\App\Livewire\Jadwal\RequestManager::class, ['period' => $period]);
        
        // 3 request pertama harus berhasil
        $component->set('selectedEmployee', $employee->id)
            ->set('tanggal', '2026-02-05')->set('jenis', 'off')->call('addRequest')
            ->set('selectedEmployee', $employee->id)
            ->set('tanggal', '2026-02-10')->set('jenis', 'm')->call('addRequest')
            ->set('selectedEmployee', $employee->id)
            ->set('tanggal', '2026-02-15')->set('jenis', 'c')->call('addRequest');
        
        $this->assertEquals(3, Request::where('employee_id', $employee->id)->count());
        
        // Request ke-4 harus ditolak: count tetap 3 dan tanggal ke-4 tidak tersimpan
        $component->set('selectedEmployee', $employee->id)
            ->set('tanggal', '2026-02-20')->set('jenis', 'off')->call('addRequest');
        
        $this->assertEquals(3, Request::where('employee_id', $employee->id)->count(), 'Request ke-4 harus ditolak (max 3)');
        $this->assertDatabaseMissing('requests', [
            'employee_id' => $employee->id,
            'tanggal' => '2026-02-20',
        ]);
    }

    public function test_cuti_dan_request_tidak_tertimpa()
    {
        $period = Period::create([
            'bulan' => 2,
            'tahun' => 2026,
            'status' => 'draft'
        ]);
        
        $employee = $this->employees['karyawan'][0];
        
        // Add cuti
        Leave::create([
            'employee_id' => $employee->id,
            'tanggal' => '2026-02-05'
        ]);
        
        // Add request
        Request::create([
            'period_id' => $period->id,
            'employee_id' => $employee->id,
            'tanggal' => '2026-02-10',
            'jenis' => 'm'
        ]);
        
        // Generate schedule
        $generator = new ScheduleGenerator();
        $generator->generate($period);
        
        // Check cuti entry exists
        $cutiEntry = Entry::where('period_id', $period->id)
            ->where('employee_id', $employee->id)
             ->whereDate('tanggal', '2026-02-05')
            ->first();
        
        $this->assertNotNull($cutiEntry);
        $this->assertEquals('cuti', $cutiEntry->type);
        
        // Check request entry exists
        $requestEntry = Entry::where('period_id', $period->id)
            ->where('employee_id', $employee->id)
             ->whereDate('tanggal', '2026-02-10')
            ->first();
        
        $this->assertNotNull($requestEntry);
        $this->assertEquals('m', $requestEntry->type);
        $this->assertTrue($requestEntry->is_request);
    }

    public function test_setiap_karyawan_dapat_4_off_per_bulan()
    {
        $period = Period::create([
            'bulan' => 3,
            'tahun' => 2026,
            'status' => 'draft'
        ]);
        
        // Generate schedule
        $generator = new ScheduleGenerator();
        $generator->generate($period);
        
        // Check each employee has exactly 4 OFF (excluding cuti)
        foreach (Employee::where('aktif', true)->get() as $employee) {
            $offCount = Entry::where('period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->where('type', 'off')
                ->count();
            
            $this->assertEquals(4, $offCount, "Employee {$employee->nama} harus punya 4 OFF");
        }
    }

    public function test_rekap_cocok_dengan_isi_sel()
    {
        $period = Period::create([
            'bulan' => 3,
            'tahun' => 2026,
            'status' => 'draft'
        ]);
        
        // Generate schedule
        $generator = new ScheduleGenerator();
        $generator->generate($period);
        
        $recapService = new RecapService();
        
        foreach (Employee::where('aktif', true)->get() as $employee) {
            $recap = $recapService->getRecap($period, $employee);
            
            // Count actual entries
            $mCount = Entry::where('period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->where('type', 'm')
                ->count();
            
            $cCount = Entry::where('period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->where('type', 'c')
                ->count();
            
            $offCount = Entry::where('period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->where('type', 'off')
                ->count();
            
            $cutiCount = Entry::where('period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->where('type', 'cuti')
                ->count();
            
            $this->assertEquals($mCount, $recap['M'], "M tidak cocok untuk {$employee->nama}");
            $this->assertEquals($cCount, $recap['C'], "C tidak cocok untuk {$employee->nama}");
            $this->assertEquals($offCount, $recap['OFF'], "OFF tidak cocok untuk {$employee->nama}");
            $this->assertEquals($cutiCount, $recap['CUTI'], "CUTI tidak cocok untuk {$employee->nama}");
            $this->assertEquals($mCount + $cCount, $recap['HK'], "HK tidak cocok untuk {$employee->nama}");
        }
    }

    public function test_jadwal_februari_28_hari_benar()
    {
        $period = Period::create([
            'bulan' => 2,
            'tahun' => 2026,
            'status' => 'draft'
        ]);
        
        // Generate schedule
        $generator = new ScheduleGenerator();
        $generator->generate($period);
        
        // Check total days
        $this->assertEquals(28, $period->daysInMonth());
        
        // Check each employee has entries for all 28 days
        foreach (Employee::where('aktif', true)->get() as $employee) {
            $entryCount = Entry::where('period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->count();
            
            $this->assertEquals(28, $entryCount, "Employee {$employee->nama} harus punya 28 entries untuk Februari");
        }
    }

    public function test_jadwal_bulan_31_hari_benar()
    {
        $period = Period::create([
            'bulan' => 3, // March has 31 days
            'tahun' => 2026,
            'status' => 'draft'
        ]);
        
        // Generate schedule
        $generator = new ScheduleGenerator();
        $generator->generate($period);
        
        // Check total days
        $this->assertEquals(31, $period->daysInMonth());
        
        // Check each employee has entries for all 31 days
        foreach (Employee::where('aktif', true)->get() as $employee) {
            $entryCount = Entry::where('period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->count();
            
            $this->assertEquals(31, $entryCount, "Employee {$employee->nama} harus punya 31 entries untuk Maret");
        }
    }

    public function test_pdf_berhasil_dibuat()
    {
        $this->actingAs($this->user);
        
        $period = Period::create([
            'bulan' => 3,
            'tahun' => 2026,
            'status' => 'draft'
        ]);
        
        // Generate schedule
        $generator = new ScheduleGenerator();
        $generator->generate($period);
        
        // Try to download PDF
        $response = $this->get("/jadwal/{$period->id}/pdf");
        
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_tidak_ada_off_pada_tanggal_gc()
    {
        $period = Period::create([
            'bulan' => 3,
            'tahun' => 2026,
            'status' => 'draft'
        ]);
        
        // Set GC date
        GcDate::create([
            'period_id' => $period->id,
            'tanggal' => '2026-03-15'
        ]);
        
        // Generate schedule
        $generator = new ScheduleGenerator();
        $generator->generate($period);
        
        // Check no OFF on GC date
        $offOnGc = Entry::where('period_id', $period->id)
             ->whereDate('tanggal', '2026-03-15')
            ->where('type', 'off')
            ->count();
        
        $this->assertEquals(0, $offOnGc, 'Tidak boleh ada OFF pada tanggal GC');
    }

    public function test_ngosek_sebelum_libur()
    {
        $period = Period::create([
            'bulan' => 3,
            'tahun' => 2026,
            'status' => 'draft'
        ]);
        
        // Generate schedule
        $generator = new ScheduleGenerator();
        $generator->generate($period);
        
        // Check ngosek before OFF for each employee
        foreach (Employee::where('aktif', true)->get() as $employee) {
            $entries = Entry::where('period_id', $period->id)
                ->where('employee_id', $employee->id)
                ->orderBy('tanggal')
                ->get();
            
            foreach ($entries as $i => $entry) {
                if ($entry->type === 'off' && $i > 0) {
                    $prevEntry = $entries[$i - 1];
                    
                    // Check previous day has ngosek task
                    $this->assertEquals('ngosek', $prevEntry->task, 
                        "Hari sebelum OFF harus ada ngosek untuk {$employee->nama} tanggal {$entry->tanggal}");
                    
                    // Check female employees have 'm' shift before OFF
                    if ($employee->gender === 'P') {
                        $this->assertEquals('m', $prevEntry->type, 
                            "Karyawan perempuan {$employee->nama} harus shift 'm' sebelum OFF");
                    }
                }
            }
        }
    }
}
