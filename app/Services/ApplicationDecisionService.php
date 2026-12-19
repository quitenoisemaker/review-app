<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApplicationDecisionService
{
    /**
     * @throws ValidationException
     */
    public function decide(Application $application, ApplicationStatus $newStatus): Application
    {
        if (! $application->status->canTransitionTo($newStatus)) {
            throw ValidationException::withMessages([
                'status' => sprintf(
                    'Cannot change application status from %s to %s. Only New applications can be Shortlisted or Declined.',
                    $application->status->value,
                    $newStatus->value,
                ),
            ]);
        }

        return DB::transaction(function () use ($application, $newStatus): Application {
            $application->status = $newStatus;
            $application->save();

            return $application->load('role');
        });
    }
}
