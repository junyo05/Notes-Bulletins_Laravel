<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\DepartmentHead;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ETUDIANT
        $user = User::create([
            'name'     => 'Passou Test',
            'email'    => 'passou@test.com',
            'password' => Hash::make('test12'),
            'role'     => 'student',
        ]);
        Student::create([
            'user_id'          => $user->id,
            'numero_etudiant'  => '202200001',
            'niveau'           => 'L3',
            'specialite'       => 'Informatique',
        ]);

        // PROF
        $user = User::create([
            'name'     => 'Prof Test',
            'email'    => 'prof@test.com',
            'password' => Hash::make('testprof12'),
            'role'     => 'teacher',
        ]);
        Teacher::create([
            'user_id' => $user->id,
            'grade'   => 'Dr.',
        ]);

        // CHEF DE DEPARTEMENT
        $user = User::create([
            'name'     => 'Chef Dept Test',
            'email'    => 'dept@test.com',
            'password' => Hash::make('testdept12'),
            'role'     => 'department_head',
        ]);
        DepartmentHead::create([
            'user_id'     => $user->id,
            'departement' => 'Informatique',
        ]);
    }
}