<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Exception;

class SetupDatabase extends Command
{
    protected $signature = 'setup:database';
    protected $description = 'Setup database dan seed data awal';

    public function handle()
    {
        $this->info('=== Setup Database Shift Karyawan ===');
        $this->newLine();

        // Check DB connection
        try {
            DB::connection()->getPdo();
            $this->info('✓ Koneksi database berhasil');
        } catch (Exception $e) {
            $this->error('✗ Gagal koneksi database!');
            $this->error('Pastikan MySQL berjalan dan .env sudah dikonfigurasi dengan benar.');
            $this->newLine();
            $this->line('Edit file .env:');
            $this->line('DB_CONNECTION=mysql');
            $this->line('DB_HOST=127.0.0.1');
            $this->line('DB_PORT=3306');
            $this->line('DB_DATABASE=shift_karyawan');
            $this->line('DB_USERNAME=root');
            $this->line('DB_PASSWORD=');
            $this->newLine();
            $this->line('Lalu jalankan:');
            $this->line('php artisan config:clear');
            $this->line('php artisan setup:database');
            return 1;
        }

        // Check if tables exist
        $tablesExist = DB::select("SHOW TABLES LIKE 'employees'");
        
        if (empty($tablesExist)) {
            $this->info('Running migrations...');
            $this->call('migrate');
        } else {
            $this->info('✓ Tables sudah ada');
        }

        // Check if data exists
        $userCount = DB::table('users')->count();
        $employeeCount = DB::table('employees')->count();

        if ($userCount === 0 || $employeeCount === 0) {
            $this->info('Seeding data...');
            $this->call('db:seed');
        } else {
            $this->warn('Data sudah ada. Skip seeding.');
            $this->line("Users: {$userCount}, Employees: {$employeeCount}");
        }

        $this->newLine();
        $this->info('=== Setup Selesai! ===');
        $this->newLine();
        $this->line('Login dengan:');
        $this->line('Email: admin@toko.com');
        $this->line('Password: password123');
        $this->newLine();
        $this->line('Jalankan server:');
        $this->line('php artisan serve');

        return 0;
    }
}
