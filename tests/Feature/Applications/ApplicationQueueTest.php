<?php

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Role;
use Database\Seeders\RecruitmentSeeder;

test('it lists available roles', function () {
    $this->seed(RecruitmentSeeder::class);

    $response = $this->getJson('/api/roles');

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name'],
            ],
        ]);
});

test('it returns applications only for the selected role', function () {
    $backendRole = Role::factory()->create(['name' => 'Senior Backend Engineer']);
    $productRole = Role::factory()->create(['name' => 'Full-Stack Product Engineer']);

    $backendApplicant = Application::factory()->for($backendRole)->create([
        'applicant_name' => 'Amina Okafor',
        'status' => ApplicationStatus::New,
    ]);

    Application::factory()->for($productRole)->create([
        'applicant_name' => 'Sofia Alvarez',
        'status' => ApplicationStatus::New,
    ]);

    $response = $this->getJson("/api/applications?role_id={$backendRole->id}");

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $backendApplicant->id)
        ->assertJsonPath('data.0.applicant_name', 'Amina Okafor')
        ->assertJsonPath('data.0.status', 'New')
        ->assertJsonPath('data.0.role.id', $backendRole->id)
        ->assertJsonPath('data.0.role.name', 'Senior Backend Engineer');
});

test('it filters applications by status within the selected role', function () {
    $role = Role::factory()->create(['name' => 'Senior Backend Engineer']);
    $otherRole = Role::factory()->create(['name' => 'Full-Stack Product Engineer']);

    Application::factory()->for($role)->create([
        'applicant_name' => 'New Candidate',
        'status' => ApplicationStatus::New,
    ]);

    $shortlisted = Application::factory()->for($role)->shortlisted()->create([
        'applicant_name' => 'Shortlisted Candidate',
    ]);

    Application::factory()->for($role)->declined()->create([
        'applicant_name' => 'Declined Candidate',
    ]);

    Application::factory()->for($otherRole)->shortlisted()->create([
        'applicant_name' => 'Other Role Shortlisted',
    ]);

    $response = $this->getJson("/api/applications?role_id={$role->id}&status=Shortlisted");

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $shortlisted->id)
        ->assertJsonPath('data.0.applicant_name', 'Shortlisted Candidate')
        ->assertJsonPath('data.0.status', 'Shortlisted');
});

test('it lists all applications across roles when no role_id is provided', function () {
    $backendRole = Role::factory()->create(['name' => 'Senior Backend Engineer']);
    $productRole = Role::factory()->create(['name' => 'Full-Stack Product Engineer']);

    Application::factory()->for($backendRole)->create([
        'applicant_name' => 'Amina Okafor',
        'status' => ApplicationStatus::New,
    ]);

    Application::factory()->for($productRole)->create([
        'applicant_name' => 'Sofia Alvarez',
        'status' => ApplicationStatus::Shortlisted,
    ]);

    $response = $this->getJson('/api/applications');

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

test('it rejects invalid role_id and unsupported status filters', function () {
    $role = Role::factory()->create();

    $this->getJson('/api/applications?role_id=999999')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['role_id']);

    $this->getJson("/api/applications?role_id={$role->id}&status=Hired")
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['status']);
});
