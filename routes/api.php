<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\IncidentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('forgot_password', [AuthController::class, 'forgotPassword']);
Route::post('reset_password', [AuthController::class, 'resetPassword'])->name('reset-password');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::prefix('incident')->group(function () {
        Route::get('/', [IncidentController::class, 'index']);
        Route::post('save', [IncidentController::class, 'store']);
        Route::get('view/{id}', [IncidentController::class, 'show']);
        Route::get('edit/{id}', [IncidentController::class, 'edit']);
        Route::put('update/{id}', [IncidentController::class, 'update']);
    });
    Route::post('reporter_info', [IncidentController::class, 'getReporterInfo']);
});
