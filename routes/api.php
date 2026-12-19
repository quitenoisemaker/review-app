<?php

use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\ApplicationDecisionController;
use App\Http\Controllers\Api\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/roles', [RoleController::class, 'index'])->name('api.roles.index');
Route::get('/applications', [ApplicationController::class, 'index'])->name('api.applications.index');
Route::patch('/applications/{application}/decision', ApplicationDecisionController::class)->name('api.applications.decision');
