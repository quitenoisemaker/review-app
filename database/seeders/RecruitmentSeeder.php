<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RecruitmentSeeder extends Seeder
{
    public function run(): void
    {
        $rolesData = [
            'Senior Backend Engineer' => [
                ['applicant_name' => 'Amina Okafor', 'status' => ApplicationStatus::New],
                ['applicant_name' => 'Daniel Mensah', 'status' => ApplicationStatus::New],
                ['applicant_name' => 'Priya Nair', 'status' => ApplicationStatus::Shortlisted],
                ['applicant_name' => 'Lucas Meyer', 'status' => ApplicationStatus::Declined],
            ],
            'Full-Stack Product Engineer' => [
                ['applicant_name' => 'Sofia Alvarez', 'status' => ApplicationStatus::New],
                ['applicant_name' => 'Chidi Nwosu', 'status' => ApplicationStatus::New],
                ['applicant_name' => 'Hannah Kim', 'status' => ApplicationStatus::New],
                ['applicant_name' => 'Ethan Brooks', 'status' => ApplicationStatus::Shortlisted],
                ['applicant_name' => 'Maya Patel', 'status' => ApplicationStatus::Declined],
            ],
        ];

        foreach ($rolesData as $roleName => $applicants) {
            $role = Role::firstOrCreate(['name' => $roleName]);

            foreach ($applicants as $applicant) {
                Application::firstOrCreate(
                    [
                        'role_id' => $role->id,
                        'applicant_name' => $applicant['applicant_name'],
                    ],
                    [
                        'status' => $applicant['status'],
                    ],
                );
            }
        }
    }
}
