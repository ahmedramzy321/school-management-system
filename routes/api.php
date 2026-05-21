<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\StudentApiController;
use App\Http\Controllers\Api\TeacherApiController;
use App\Http\Controllers\Api\StaffApiController;
use App\Http\Controllers\Api\SubjectApiController;
use App\Http\Controllers\Api\AcademicYearApiController;
use App\Http\Controllers\Api\AttendanceApiController;
use App\Http\Controllers\Api\ExamApiController;
use App\Http\Controllers\Api\QueryConsoleApiController;
use App\Http\Controllers\Api\SqlServerApiController;

Route::post('/login',  [AuthApiController::class, 'login']);
Route::post('/logout', [AuthApiController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me']);

    Route::get('/dashboard/stats', [DashboardApiController::class, 'stats']);

    Route::apiResource('students',       StudentApiController::class);
    Route::apiResource('teachers',       TeacherApiController::class);
    Route::apiResource('staff',          StaffApiController::class);
    Route::apiResource('subjects',       SubjectApiController::class);
    Route::apiResource('academic-years', AcademicYearApiController::class);
    Route::apiResource('attendance',     AttendanceApiController::class);
    Route::apiResource('exams',          ExamApiController::class);

    Route::patch('academic-years/{academicYear}/activate', [AcademicYearApiController::class, 'activate']);

    Route::post('/query-console/run', [QueryConsoleApiController::class, 'run'])
        ->middleware('permission:access_query_console');

    Route::prefix('sqlsrv')->group(function () {
        Route::get('/test',      [SqlServerApiController::class, 'test']);
        Route::get('/students',  [SqlServerApiController::class, 'students']);
        Route::get('/teachers',  [SqlServerApiController::class, 'teachers']);
        Route::post('/sync',     [SqlServerApiController::class, 'sync']);
        Route::get('/logs',      [SqlServerApiController::class, 'logs']);
    });
});
