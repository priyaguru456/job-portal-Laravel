<?php

use Illuminate\Support\Facades\Route;

// =====================
// USER CONTROLLERS
// =====================
use App\Http\Controllers\User\AuthController as UserAuth;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\JobController;

// =====================
// ADMIN CONTROLLERS
// =====================
use App\Http\Controllers\Admin\AuthController as AdminAuth;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\JobController as AdminJob;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Home page – list all jobs
Route::get('/', [JobController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| USER AUTH ROUTES
|--------------------------------------------------------------------------
*/

// Login
Route::get('/login', [UserAuth::class, 'login'])->name('user.login');
Route::post('/login', [UserAuth::class, 'loginPost']);

// Register
Route::get('/register', [UserAuth::class, 'register'])->name('user.register');
Route::post('/register', [UserAuth::class, 'registerPost']);

/*
|--------------------------------------------------------------------------
| USER PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // User dashboard
    Route::get('/dashboard', [UserDashboard::class, 'index'])
        ->name('user.dashboard');

    // View applied jobs
    Route::get('/my-applications', [UserDashboard::class, 'applications'])
        ->name('user.applications');

    // Apply for a job
    Route::post('/apply/{job}', [JobController::class, 'apply'])
        ->name('job.apply');

    // User logout
    Route::post('/logout', [UserAuth::class, 'logout'])
        ->name('user.logout');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // Admin login
    Route::get('/login', [AdminAuth::class, 'login'])->name('admin.login');
    Route::post('/login', [AdminAuth::class, 'loginPost']);

    // Admin protected routes
    Route::middleware('auth:admin')->group(function () {

        // Admin dashboard
        Route::get('/dashboard', [AdminDashboard::class, 'index'])
            ->name('admin.dashboard');

        // Job management
        Route::get('/jobs', [AdminJob::class, 'index'])
            ->name('admin.jobs');

        Route::get('/jobs/create', [AdminJob::class, 'create'])
            ->name('admin.jobs.create');

        Route::post('/jobs', [AdminJob::class, 'store'])
            ->name('admin.jobs.store');

        Route::get('/jobs/{job}/edit', [AdminJob::class, 'edit'])
            ->name('admin.jobs.edit');

        Route::put('/jobs/{job}', [AdminJob::class, 'update'])
            ->name('admin.jobs.update');

        Route::delete('/jobs/{job}', [AdminJob::class, 'destroy'])
            ->name('admin.jobs.delete');

        // Admin logout
        Route::post('/logout', [AdminAuth::class, 'logout'])
            ->name('admin.logout');
    });
});
