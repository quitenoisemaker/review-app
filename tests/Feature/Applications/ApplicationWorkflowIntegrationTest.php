<?php

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Role;
use Inertia\Testing\AssertableInertia;

test('the home page renders the applicant review queue inertia component', function () {
    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->component('applications/index'));
});

test('a saved decision persists across subsequent queue fetches and status filters', function () {
    $role = Role::factory()->create(['name' => 'Senior Backend Engineer']);
    $otherRole = Role::factory()->create(['name' => 'Full-Stack Product Engineer']);

    $application = Application::factory()->for($role)->create([
        'applicant_name' => 'Amina Okafor',
        'status' => ApplicationStatus::New,
    ]);

    Application::factory()->for($otherRole)->create([
        'applicant_name' => 'Sofia Alvarez',
        'status' => ApplicationStatus::New,
    ]);

    $this->patchJson("/api/applications/{$application->id}/decision", [
        'status' => ApplicationStatus::Shortlisted->value,
    ])->assertOk();

    // Simulate page refresh: re-fetching queue for the selected role reflects persisted status.
    $this->getJson("/api/applications?role_id={$role->id}")
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $application->id)
        ->assertJsonPath('data.0.status', ApplicationStatus::Shortlisted->value);

    // Status filter 'New' no longer includes the shortlisted applicant.
    $this->getJson("/api/applications?role_id={$role->id}&status=New")
        ->assertOk()
        ->assertJsonCount(0, 'data');

    // Status filter 'Shortlisted' includes the shortlisted applicant.
    $this->getJson("/api/applications?role_id={$role->id}&status=Shortlisted")
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $application->id);
});

test('a rejected decision returns a clear error message and preserves the saved status on subsequent fetches', function () {
    $role = Role::factory()->create(['name' => 'Senior Backend Engineer']);
    $application = Application::factory()->for($role)->shortlisted()->create([
        'applicant_name' => 'Priya Nair',
    ]);

    $response = $this->patchJson("/api/applications/{$application->id}/decision", [
        'status' => ApplicationStatus::Declined->value,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['status'])
        ->assertJsonPath(
            'errors.status.0',
            'Cannot change application status from Shortlisted to Declined. Only New applications can be Shortlisted or Declined.',
        );

    $this->getJson("/api/applications?role_id={$role->id}")
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $application->id)
        ->assertJsonPath('data.0.status', ApplicationStatus::Shortlisted->value);
});
