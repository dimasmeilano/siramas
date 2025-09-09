<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationController;


Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/organization', [OrganizationController::class, 'show'])->middleware('permission:organization.view');
    Route::put('/organization', [OrganizationController::class, 'update'])->middleware('permission:organization.update');
    Route::post('/organization/logo', [OrganizationController::class, 'uploadLogo'])->middleware('permission:organization.update_media');
    Route::post('/organization/masjid-photo', [OrganizationController::class, 'uploadMasjidPhoto'])->middleware('permission:organization.update_media');
});
