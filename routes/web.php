<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\StudentController;
use App\Http\Controllers\Web\TeacherController;
use App\Http\Controllers\Web\StaffController;
use App\Http\Controllers\Web\ParentController;
use App\Http\Controllers\Web\SubjectController;
use App\Http\Controllers\Web\AcademicYearController;
use App\Http\Controllers\Web\ClassroomController;
use App\Http\Controllers\Web\SectionController;
use App\Http\Controllers\Web\AttendanceController;
use App\Http\Controllers\Web\ExamController;
use App\Http\Controllers\Web\ExamResultController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\QueryConsoleController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\RoleController;
use App\Http\Controllers\Web\SettingController;
use App\Http\Controllers\Web\ActivityController;
use App\Http\Controllers\Web\ProfileController;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('students',       StudentController::class);
    Route::resource('teachers',       TeacherController::class);
    Route::resource('staff',          StaffController::class);
    Route::resource('parents',        ParentController::class);
    Route::resource('subjects',       SubjectController::class);
    Route::resource('academic-years', AcademicYearController::class);
    Route::resource('classrooms',     ClassroomController::class);
    Route::resource('sections',       SectionController::class);
    Route::resource('attendance',     AttendanceController::class);
    Route::resource('exams',          ExamController::class);
    Route::resource('exam-results',   ExamResultController::class);
    Route::resource('notifications',  NotificationController::class);

    Route::patch('academic-years/{academicYear}/activate', [AcademicYearController::class, 'activate'])
        ->name('academic-years.activate');

    Route::middleware('permission:access_query_console')->group(function () {
        Route::get('/query-console',  [QueryConsoleController::class, 'index'])->name('query-console.index');
        Route::post('/query-console/run', [QueryConsoleController::class, 'run'])->name('query-console.run');
    });

    Route::middleware('permission:manage_roles')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
    });

    Route::middleware('permission:manage_settings')->group(function () {
        Route::resource('settings', SettingController::class);
    });

    Route::resource('activities', ActivityController::class);
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',    [ProfileController::class, 'update'])->name('profile.update');
});
