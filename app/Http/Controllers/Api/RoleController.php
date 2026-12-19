<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use App\Services\ApplicationService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RoleController extends Controller
{
    public function __construct(
        private readonly ApplicationService $applicationService,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return RoleResource::collection(
            $this->applicationService->getRoles(),
        );
    }
}
