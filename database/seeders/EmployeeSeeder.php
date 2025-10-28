<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::create([
            'nik' => 'emp-0001',
            'name'=> 'Ahmad',
            'gender'=> 'Laki-laki',
            'email'=> 'ahmad.wijaya@company.com',
            'position'=> 'Senior Developer',
            'department'=> 'IT',
            'joinDate'=> '2020-03-15',
            'maritalStatus'=> 'Menikah',
            'employementStatus'=> 'Aktif',
            'photo'=> 'https://i.pravatar.cc/150?img=12',
            'salary'=> 15000000,
        ]);
        Employee::create([
            'nik' => 'emp-0002',
            'name'=> 'Ahmad',
            'gender'=> 'Laki-laki',
            'email'=> 'ahmad.wijaya@company.com',
            'position'=> 'Senior Developer',
            'department'=> 'IT',
            'joinDate'=> '2020-03-15',
            'maritalStatus'=> 'Menikah',
            'employementStatus'=> 'Aktif',
            'photo'=> 'https://i.pravatar.cc/150?img=12',
            'salary'=> 15000000,
        ]);
    }
}
