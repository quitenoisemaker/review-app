<?php

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Role;

test('a valid decision to shortlist a new application is saved and persists in the database', function () {
    $role = Role::factory()->create(['name' => 'Senior Backend Engineer']);
    $application = Application::factory()->for($role)->create([
        'applicant_name' => 'Amina Okafor',
        'status' => ApplicationStatus::New,
    ]);

    $response = $this->patchJson("/api/applications/{$application->id}/decision", [
        'status' => ApplicationStatus::Shortlisted->value,
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.id', $application->id)
        ->assertJsonPath('data.applicant_name', 'Amina Okafor')
        ->assertJsonPath('data.status', ApplicationStatus::Shortlisted->value)
        ->assertJsonPath('data.role.id', $role->id)
        ->assertJsonPath('data.role.name', 'Senior Backend Engineer');

    $this->assertDatabaseHas('applications', [
        'id' => $application->id,
        'status' => ApplicationStatus::Shortlisted->value,
    ]);
});

test('a valid decision to decline a new application is saved and persists in the database', function () {
    $role = Role::factory()->create(['name' => 'Full-Stack Product Engineer']);
    $application = Application::factory()->for($role)->create([
        'applicant_name' => 'Sofia Alvarez',
        'status' => ApplicationStatus::New,
    ]);

    $response = $this->patchJson("/api/applications/{$application->id}/decision", [
        'status' => ApplicationStatus::Declined->value,
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.id', $application->id)
        ->assertJsonPath('data.status', ApplicationStatus::Declined->value);

    $this->assertDatabaseHas('applications', [
        'id' => $application->id,
        'status' => ApplicationStatus::Declined->value,
    ]);
});

test('invalid status transitions are rejected and leave the existing record unchanged', function (
    ApplicationStatus $currentStatus,
    ApplicationStatus $attemptedStatus,
) {
    $application = Application::factory()->create([
        'status' => $currentStatus,
    ]);

    $response = $this->patchJson("/api/applications/{$application->id}/decision", [
        'status' => $attemptedStatus->value,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['status']);

    $this->assertDatabaseHas('applications', [
        'id' => $application->id,
        'status' => $currentStatus->value,
    ]);
})->with([
    'Shortlisted to Declined' => [ApplicationStatus::Shortlisted, ApplicationStatus::Declined],
    'Declined to Shortlisted' => [ApplicationStatus::Declined, ApplicationStatus::Shortlisted],
    'Shortlisted to New' => [ApplicationStatus::Shortlisted, ApplicationStatus::New],
    'Declined to New' => [ApplicationStatus::Declined, ApplicationStatus::New],
    'New to New' => [ApplicationStatus::New, ApplicationStatus::New],
]);

test('unsupported or missing status values are rejected and leave the record unchanged', function (mixed $invalidStatus) {
    $application = Application::factory()->create([
        'status' => ApplicationStatus::New,
    ]);

    $payload = $invalidStatus === null ? [] : ['status' => $invalidStatus];

    $response = $this->patchJson("/api/applications/{$application->id}/decision", $payload);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['status']);

    $this->assertDatabaseHas('applications', [
        'id' => $application->id,
        'status' => ApplicationStatus::New->value,
    ]);
})->with([
    'unsupported status value' => ['Hired'],
    'empty string' => [''],
    'missing status' => [null],
]);
