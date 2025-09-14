<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\HomeController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/**
 * Base URL - Redirects to the login page
 */
Route::get('/', function () {
    return view('auth.login');
});

/**
 * Laravel's built-in authentication routes
 * (login, register, forgot password, etc.)
 */
Auth::routes();

/**
 * Protected routes - Only accessible to authenticated users
 */
Route::middleware(['auth'])->group(function () {
    // Dashboard / Home route
    Route::get('home', [HomeController::class, 'index'])->name('home');
    
    // Incident management routes by use prefix
    Route::prefix('incident')->group(function () {
        // Show form to create a new incident
        Route::get('create', [IncidentController::class, 'create'])->name('incident.create');

        // Store a newly created incident in the database
        Route::post('save', [IncidentController::class, 'store'])->name('incident.store');

        // Show form to edit an existing incident
        Route::get('edit/{id}', [IncidentController::class, 'edit'])->name('incident.edit');

        // Update the incident in the database
        Route::post('update', [IncidentController::class, 'update'])->name('incident.update');

        // View details of a specific incident
        Route::get('view/{id}', [IncidentController::class, 'show'])->name('incident.show');

        // Fetch reporter information via AJAX request
        Route::get('get-reporter-info', [IncidentController::class, 'getReporterInfo'])->name('reporter.get.info');

    });

});
