<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('SM_EMAIL', 'admin@toko.com')],
            ['name' => 'Store Manager', 'password' => Hash::make(env('SM_PASSWORD', 'password123'))]
        );

        $data = [
            // Store Manager
            ['nik' => 'SM001', 'nama' => 'Budi Santoso', 'kelompok' => 'Store Manager', 'gender' => 'L', 'urutan' => 1],

            // Karyawan
            ['nik' => 'K001', 'nama' => 'Siti Aminah', 'kelompok' => 'Karyawan', 'gender' => 'P', 'urutan' => 1],
            ['nik' => 'K002', 'nama' => 'Andi Wijaya', 'kelompok' => 'Karyawan', 'gender' => 'L', 'urutan' => 2],
            ['nik' => 'K003', 'nama' => 'Dewi Lestari', 'kelompok' => 'Karyawan', 'gender' => 'P', 'urutan' => 3],
            ['nik' => 'K004', 'nama' => 'Rina Kartika', 'kelompok' => 'Karyawan', 'gender' => 'P', 'urutan' => 4],
            ['nik' => 'K005', 'nama' => 'Joko Prasetyo', 'kelompok' => 'Karyawan', 'gender' => 'L', 'urutan' => 5],

            // Kasir
            ['nik' => 'KS001', 'nama' => 'Maya Putri', 'kelompok' => 'Kasir', 'gender' => 'P', 'urutan' => 1],
            ['nik' => 'KS002', 'nama' => 'Rizky Pratama', 'kelompok' => 'Kasir', 'gender' => 'L', 'urutan' => 2],
            ['nik' => 'KS003', 'nama' => 'Lina Marlina', 'kelompok' => 'Kasir', 'gender' => 'P', 'urutan' => 3],
            ['nik' => 'KS004', 'nama' => 'Fajar Nugroho', 'kelompok' => 'Kasir', 'gender' => 'L', 'urutan' => 4],
            ['nik' => 'KS005', 'nama' => 'Ayu Wulandari', 'kelompok' => 'Kasir', 'gender' => 'P', 'urutan' => 5],
            ['nik' => 'KS006', 'nama' => 'Dimas Saputra', 'kelompok' => 'Kasir', 'gender' => 'L', 'urutan' => 6],
            ['nik' => 'KS007', 'nama' => 'Nurul Hidayah', 'kelompok' => 'Kasir', 'gender' => 'P', 'urutan' => 7],
        ];

        foreach ($data as $row) {
            Employee::updateOrCreate(['nik' => $row['nik']], $row);
        }
    }
}
