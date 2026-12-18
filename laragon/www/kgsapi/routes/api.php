<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClassItemController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\FacilityController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\ContactMessageController;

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

// Authenticated user check ke liye (Laravel default)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// 1. Classes Routes
Route::get('/classes', [ClassItemController::class, 'index']);
Route::post('/classes', [ClassItemController::class, 'store']);

// 2. Teachers Routes
Route::get('/teachers', [TeacherController::class, 'index']);
Route::post('/teachers', [TeacherController::class, 'store']);

// 3. Facilities Routes
Route::get('/facilities', [FacilityController::class, 'index']);
Route::post('/facilities', [FacilityController::class, 'store']);

// 4. Appointments Routes
Route::get('/appointments', [AppointmentController::class, 'index']);
Route::post('/appointments', [AppointmentController::class, 'store']);

// 5. Contact Messages Routes
Route::get('/contact', [ContactMessageController::class, 'index']);
Route::post('/contact', [ContactMessageController::class, 'store']);