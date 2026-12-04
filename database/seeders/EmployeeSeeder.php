<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['nip' => 'EMP001', 'name' => 'Budi Santoso', 'position' => 'Senior Developer', 'department' => 'IT', 'email' => 'budi@company.com', 'photo' => 'https://i.pravatar.cc/300?img=11'],
            ['nip' => 'EMP002', 'name' => 'Siti Rahma', 'position' => 'UI/UX Designer', 'department' => 'Design', 'email' => 'siti@company.com', 'photo' => 'https://i.pravatar.cc/300?img=5'],
            ['nip' => 'EMP003', 'name' => 'Ahmad Fauzi', 'position' => 'Project Manager', 'department' => 'Management', 'email' => 'ahmad@company.com', 'photo' => 'https://i.pravatar.cc/300?img=12'],
            ['nip' => 'EMP004', 'name' => 'Dewi Lestari', 'position' => 'HR Specialist', 'department' => 'HR', 'email' => 'dewi@company.com', 'photo' => 'https://i.pravatar.cc/300?img=9'],
            ['nip' => 'EMP005', 'name' => 'Rian Hidayat', 'position' => 'Backend Engineer', 'department' => 'IT', 'email' => 'rian@company.com', 'photo' => 'https://i.pravatar.cc/300?img=13'],
            ['nip' => 'EMP006', 'name' => 'Eka Putri', 'position' => 'Digital Marketer', 'department' => 'Marketing', 'email' => 'eka@company.com', 'photo' => 'https://i.pravatar.cc/300?img=10'],
            ['nip' => 'EMP007', 'name' => 'Fajar Nugraha', 'position' => 'DevOps Engineer', 'department' => 'IT', 'email' => 'fajar@company.com', 'photo' => 'https://i.pravatar.cc/300?img=14'],
            ['nip' => 'EMP008', 'name' => 'Gita Gutawa', 'position' => 'Content Writer', 'department' => 'Marketing', 'email' => 'gita@company.com', 'photo' => 'https://i.pravatar.cc/300?img=24'],
            ['nip' => 'EMP009', 'name' => 'Hendra Setiawan', 'position' => 'QA Tester', 'department' => 'IT', 'email' => 'hendra@company.com', 'photo' => 'https://i.pravatar.cc/300?img=15'],
            ['nip' => 'EMP010', 'name' => 'Indah Permata', 'position' => 'Finance Executive', 'department' => 'Finance', 'email' => 'indah@company.com', 'photo' => 'https://i.pravatar.cc/300?img=25'],
        ];

        foreach ($employees as $emp) {
            Employee::create($emp);
        }
    }
}