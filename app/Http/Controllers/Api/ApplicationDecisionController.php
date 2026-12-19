<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateApplicationDecisionRequest;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Services\ApplicationDecisionService;

class ApplicationDecisionController extends Controller
{
    public function __construct(
        private readonly ApplicationDecisionService $decisionService,
    ) {}

    public function __invoke(
        UpdateApplicationDecisionRequest $request,
        Application $application,
    ): ApplicationResource {
        $updatedApplication = $this->decisionService->decide(
            $application,
            $request->status(),
        );

        return ApplicationResource::make($updatedApplication);
    }
}
