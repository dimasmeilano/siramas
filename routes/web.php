<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn() => Inertia::render('Public/Home'))->name('home');

// Admin area (Portal Pengurus) — butuh login & peran
Route::middleware(['auth', 'verified', 'role:superadmin|admin|sekretaris|bendahara|kontributor'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/dashboard', fn() => Inertia::render('Admin/Dashboard'))->name('dashboard');
        Route::get('/settings/organization', fn() => Inertia::render('Admin/Settings/Organization'))->name('organization');

        // contoh route yang hanya boleh bendahara:
        Route::get('/finance', fn() => Inertia::render('Admin/Finance/Index'))
            ->middleware('role:superadmin|bendahara')
            ->name('finance');

        // contoh route yang butuh permission spesifik:
        Route::get('/members', fn() => Inertia::render('Admin/Members/Index'))
            ->middleware('permission:member.view')
            ->name('members');
    });

require __DIR__ . '/auth.php';
