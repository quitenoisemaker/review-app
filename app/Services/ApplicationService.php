<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class ApplicationService
{
    /**
     * @return Collection<int, Role>
     */
    public function getRoles(): Collection
    {
        return Role::query()
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, Application>
     */
    public function getApplications(?int $roleId = null, ?ApplicationStatus $status = null): Collection
    {
        return Application::query()
            ->with('role')
            ->when(
                $roleId !== null,
                fn ($query) => $query->where('role_id', $roleId),
            )
            ->when(
                $status !== null,
                fn ($query) => $query->where('status', $status->value),
            )
            ->orderBy('id')
            ->get();
    }
}
