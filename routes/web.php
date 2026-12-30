<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Auth\Login;
use App\Livewire\Karyawan\Index as KaryawanIndex;
use App\Livewire\Karyawan\Form as KaryawanForm;
use App\Livewire\Periode\Index as PeriodeIndex;
use App\Livewire\Jadwal\Editor as JadwalEditor;
use App\Livewire\Jadwal\RequestManager;

// Guest routes
Route::get('/', Login::class)->name('login')->middleware('guest');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Karyawan
    Route::get('/karyawan', KaryawanIndex::class)->name('karyawan.index');
    Route::get('/karyawan/tambah', KaryawanForm::class)->name('karyawan.create');
    Route::get('/karyawan/{employee}/edit', KaryawanForm::class)->name('karyawan.edit');

    // Periode
    Route::get('/periode', PeriodeIndex::class)->name('periode.index');

    // Jadwal
    Route::get('/jadwal/{period}', JadwalEditor::class)->name('jadwal.editor');
    Route::get('/jadwal/{period}/request', RequestManager::class)->name('jadwal.request');
    Route::get('/jadwal/{period}/pdf', [App\Http\Controllers\PdfController::class, 'download'])->name('jadwal.pdf');
});
