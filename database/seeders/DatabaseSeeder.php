<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@berkahlestari.id'],
            [
                'name' => 'Admin Berkah Lestari',
                'password' => Hash::make('password123'),
            ]
        );

        $employees = [
            [
                'nip'        => 'BLS-001',
                'name'       => 'Mega Puspita Sari',
                'position'   => 'HR & Recruitment Lead',
                'department' => 'HRGA',
                'email'      => 'megapuspita@digitechuniversity.ac.id',
                'photo'      => 'https://ui-avatars.com/api/?name=MP&background=0d233a&color=fff&size=400&bold=true',
            ],
            [
                'nip'        => 'BLS-002',
                'name'       => 'Tsabita Amalia Safira',
                'position'   => 'Recruitment Staff',
                'department' => 'HRGA',
                'email'      => 'safiratsabitaa@gmail.com',
                'photo'      => 'https://ui-avatars.com/api/?name=TA&background=1d70b8&color=fff&size=400&bold=true',
            ],
            [
                'nip'        => 'BLS-003',
                'name'       => 'Muhamad Nurrohman',
                'position'   => 'Operational',
                'department' => 'HRGA',
                'email'      => 'mnurrohman09@gmail.com',
                'photo'      => 'https://ui-avatars.com/api/?name=MN&background=1b3b6f&color=fff&size=400&bold=true',
            ],
            [
                'nip'        => 'BLS-004',
                'name'       => 'Kadirja',
                'position'   => 'General Affair',
                'department' => 'HRGA',
                'email'      => 'vr573134@gmail.com',
                'photo'      => 'https://ui-avatars.com/api/?name=K&background=4da8da&color=0d233a&size=400&bold=true',
            ],
            [
                'nip'        => 'BLS-005',
                'name'       => 'Ilham Yanuar',
                'position'   => 'General Affair',
                'department' => 'HRGA',
                'email'      => 'ilhamyanuar866@gmail.com',
                'photo'      => 'https://ui-avatars.com/api/?name=IY&background=0f4c81&color=fff&size=400&bold=true',
            ],
            [
                'nip'        => 'BLS-006',
                'name'       => 'Maesya Fihir',
                'position'   => 'Finance',
                'department' => 'Finance',
                'email'      => 'berkahlestarisolusi@gmail.com',
                'photo'      => 'https://ui-avatars.com/api/?name=MF&background=155289&color=fff&size=400&bold=true',
            ],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['nip' => $employee['nip']],
                $employee
            );
        }
    }
}