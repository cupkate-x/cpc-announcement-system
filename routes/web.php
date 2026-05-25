<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes (Unauthenticated) ───────────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/',      [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// ─── Authenticated Routes ─────────────────────────────────────────────────────

Route::middleware(['auth'])->group(function () {

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
    // VIEW ANNOUNCEMENTS (ALL LOGGED-IN USERS)
    Route::get('/announcements', [AnnouncementController::class, 'index'])
        ->name('announcements.index');

  

    // ADMIN ONLY
    Route::middleware(['admin'])->group(function () {

    Route::get('/announcements/create', [AnnouncementController::class, 'create'])
        ->name('announcements.create');

    Route::post('/announcements', [AnnouncementController::class, 'store'])
        ->name('announcements.store');

    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])
        ->name('announcements.edit');

    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])
        ->name('announcements.update');

    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
        ->name('announcements.destroy');
});

// VIEW SINGLE ANNOUNCEMENT
Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])
    ->name('announcements.show');
    
});
    // Archived (soft-deleted) announcements
    Route::prefix('announcements')->name('announcements.')->group(function () {
        Route::get('/archived/list',        [AnnouncementController::class, 'archived'])->name('archived');
        Route::patch('/{id}/restore',       [AnnouncementController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [AnnouncementController::class, 'forceDelete'])->name('force-delete');
    });
