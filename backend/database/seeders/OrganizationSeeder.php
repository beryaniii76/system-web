<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = [
            // LNU ADMIN (org_type: admin)
            ['name' => 'LNU ADMIN', 'org_role' => 'lnu_admin', 'org_type' => 'admin'],
            ['name' => 'IT SUPPORT', 'org_role' => 'lnu_admin', 'org_type' => 'admin'],

            // LNU EMPLOYEE (org_type: office)
            ['name' => 'REGISTRAR', 'org_role' => 'lnu_employee', 'org_type' => 'office'],
            ['name' => 'LNU MIS', 'org_role' => 'lnu_employee', 'org_type' => 'office'],
            ['name' => 'VPSD', 'org_role' => 'lnu_employee', 'org_type' => 'office'],
            ['name' => 'LIBRARY', 'org_role' => 'lnu_employee', 'org_type' => 'office'],

            // STUDENT ORG (org_type: academic)
            ['name' => 'BACOMMUNITY', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'BEO', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'BPED', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'COFE', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'APSS', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'DIGITS', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'EC', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'FCO', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'HRC', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'IS', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'JCO', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'MSS', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'SCO', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'SENCO', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'SEL', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'TC', 'org_role' => 'student_org', 'org_type' => 'academic'],
            ['name' => 'SQU', 'org_role' => 'student_org', 'org_type' => 'academic'],

            // SCHOOL ORG (org_type: non_academic)
            ['name' => 'LNU SSC', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'EA', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'ECEO', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'JSWAP-LNU', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'AVE', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'LNU DOST-SEI SA', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'ENCOM', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'ELASE', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'KM', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'LNU DPS', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'BD', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'LNU HIMAMAT', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'HHG', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'BMME/TM', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'LNU IFO', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'LNU MUN', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'LNU PJJI', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'LNU STE', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'MH', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'PS', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'TD', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'TLEG', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
            ['name' => 'LNU DC', 'org_role' => 'school_org', 'org_type' => 'non_academic'],
        ];

        foreach ($organizations as $org) {
            DB::table('organizations')->insert([
                'name' => $org['name'],
                'org_role' => $org['org_role'],
                'org_type' => $org['org_type'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}