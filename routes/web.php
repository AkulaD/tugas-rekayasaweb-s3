<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListworkController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminCompanyProfileController;
use App\Models\CompanyProfile;
use App\Models\Event;

Route::get('/', [HomeController::class, 'index']);

Route::get('/works', [ListworkController::class, 'index']);
Route::get('/about', function () {
    $profile = CompanyProfile::getCurrent();
    return view('page.about', compact('profile'));
});

Route::get('/project', [ListworkController::class, 'index']);
Route::get('/project/{id}', [ListworkController::class, 'show'])->name('project.detail');
Route::get('/special', function () {
    $events = Event::where('type', 'event')->orderBy('tanggal_event', 'desc')->get();
    return view('page.special', compact('events'));
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['admin.auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [AdminProjectController::class, 'store'])->name('projects.store');
    Route::put('/projects/{id}', [AdminProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{id}', [AdminProjectController::class, 'destroy'])->name('projects.destroy');
    Route::get('/projects/pdf', [AdminProjectController::class, 'exportPdf'])->name('projects.pdf');

    Route::get('/events', [AdminEventController::class, 'index'])->name('events.index');
    Route::post('/events', [AdminEventController::class, 'store'])->name('events.store');
    Route::put('/events/{id}', [AdminEventController::class, 'update'])->name('events.update');
    Route::delete('/events/{id}', [AdminEventController::class, 'destroy'])->name('events.destroy');

    Route::get('/profile', [AdminCompanyProfileController::class, 'edit'])->name('profile.index');
    Route::put('/profile', [AdminCompanyProfileController::class, 'update'])->name('profile.update');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});