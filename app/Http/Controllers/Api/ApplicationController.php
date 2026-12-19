<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplicationIndexRequest;
use App\Http\Resources\ApplicationResource;
use App\Services\ApplicationService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ApplicationController extends Controller
{
    public function __construct(
        private readonly ApplicationService $applicationService,
    ) {}

    public function index(ApplicationIndexRequest $request): AnonymousResourceCollection
    {
        return ApplicationResource::collection(
            $this->applicationService->getApplicationsForRole(
                $request->roleId(),
                $request->status(),
            ),
        );
    }
}
