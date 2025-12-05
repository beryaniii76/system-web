<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'school_id' => '2301372',
                'password' => 'password123',
                'first_name' => 'Vherrianne Jhon',
                'middle_name' => 'Sardillas',
                'last_name' => 'Dometita',
                'program' => 'BSIT',
                'organization_id' => 12, // DIGITS
                'year_level' => 3,
                'section' => 'AI33',
            ],
            [
                'school_id' => '2301656',
                'password' => 'password123',
                'first_name' => 'Lyka',
                'middle_name' => 'Junjun',
                'last_name' => 'Galanza',
                'program' => 'BPED',
                'organization_id' => 9, // BPED
                'year_level' => 2,
                'section' => 'EP23',
            ],
            [
                'school_id' => '2303046',
                'password' => 'password123',
                'first_name' => 'Meg Allison',
                'middle_name' => 'Relevo',
                'last_name' => 'Quilaquil',
                'program' => 'BSBA',
                'organization_id' => 7, // BACOMMUNITY
                'year_level' => 4,
                'section' => 'AC43',
            ],
        ];

        foreach ($students as $studentData) {
            // Create user first
            $user = User::create([
                'school_id' => $studentData['school_id'],
                'role' => 'student',
                'password' => Hash::make($studentData['password']),
            ]);

            // Create student record
            Student::create([
                'user_id' => $user->id,
                'school_id' => $studentData['school_id'],
                'first_name' => $studentData['first_name'],
                'middle_name' => $studentData['middle_name'],
                'last_name' => $studentData['last_name'],
                'program' => $studentData['program'],
                'organization_id' => $studentData['organization_id'],
                'year_level' => $studentData['year_level'],
                'section' => $studentData['section'],
                'status' => 'active',
            ]);
        }

        $this->command->info('5 students created successfully!');
    }
}