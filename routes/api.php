<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AttendanceApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Attendance API Routes
Route::prefix('attendance')->group(function () {
    Route::get('/', [AttendanceApiController::class, 'index']);
    Route::post('/', [AttendanceApiController::class, 'store']);
    Route::get('/statistics', [AttendanceApiController::class, 'statistics']);
    Route::get('/{id}', [AttendanceApiController::class, 'show']);
});