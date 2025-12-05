<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        $users = [

            // =========================
            // LNU ADMIN
            // =========================
            [
                'school_id'    => 1001,
                'role'         => 'lnu_admin',
                'password'     => Hash::make('password')
            ],
            [
                'school_id'    => 1002,
                'role'         => 'lnu_admin',
                'password'     => Hash::make('password')
            ],

            // =========================
            // LNU EMPLOYEE
            // =========================
            [
                'school_id'    => 2001,
                'role'         => 'lnu_employee',
                'password'     => Hash::make('password')
            ],
            [
                'school_id'    => 2002,
                'role'         => 'lnu_employee',
                'password'     => Hash::make('password')
            ],
            [
                'school_id'    => 2003,
                'role'         => 'lnu_employee',
                'password'     => Hash::make('password')
            ],
            [
                'school_id'    => 2004,
                'role'         => 'lnu_employee',
                'password'     => Hash::make('password')
            ],

            // =========================
            // STUDENT ORGANIZATIONS
            // =========================
            [
                'school_id'    => 3001,
                'role'         => 'student_org',
                'password'     => Hash::make('password')
            ],
            [
                'school_id'    => 3002,
                'role'         => 'student_org',
                'password'     => Hash::make('password')
            ],
            [
                'school_id'    => 3003,
                'role'         => 'student_org',
                'password'     => Hash::make('password')
            ],

            // =========================
            // SCHOOL ORGANIZATIONS
            // =========================
            [
                'school_id'    => 4001,
                'role'         => 'school_org',
                'password'     => Hash::make('password')
            ],
            [
                'school_id'    => 4002,
                'role'         => 'school_org',
                'password'     => Hash::make('password')
            ],
            [
                'school_id'    => 4003,
                'role'         => 'school_org',
                'password'     => Hash::make('password')
            ],

            // =========================
            // STUDENTS (normal login)
            // =========================
            [
                'school_id'    => 5001,
                'role'         => 'student',
                'password'     => Hash::make('password')
            ],
            [
                'school_id'    => 5002,
                'role'         => 'student',
                'password'     => Hash::make('password')
            ],
        ];

        DB::table('users')->insert($users);
    }
}
