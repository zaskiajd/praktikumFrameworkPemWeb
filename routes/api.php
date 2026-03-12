<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\DosenController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\KrsController;
use App\Http\Controllers\Api\KhsController;

Route::group(['middleware' => 'api', 'prefix' => 'auth'], function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);
});

Route::group(['middleware' => 'auth:api'], function () {
    Route::apiResource('courses', CourseController::class);
    Route::apiResource('students', StudentController::class);
    Route::get('mahasiswas', [StudentController::class, 'index']);
    Route::get('mahasiswas/{id}', [StudentController::class, 'show']);
    Route::post('mahasiswas', [StudentController::class, 'store']);
    Route::put('mahasiswas/{id}', [StudentController::class, 'update']);
    Route::delete('mahasiswas/{id}', [StudentController::class, 'destroy']);
    Route::apiResource('dosens', DosenController::class);
    Route::apiResource('schedules', ScheduleController::class);
    Route::apiResource('announcements', \App\Http\Controllers\Api\AnnouncementController::class);
    
    Route::get('profile', [StudentController::class, 'profile']);
    Route::put('profile', [StudentController::class, 'updateProfile']);
    
    Route::get('krs', [KrsController::class, 'index']);
    Route::post('krs', [KrsController::class, 'store']);
    Route::delete('krs/{id}', [KrsController::class, 'destroy']);
    
    Route::get('khs', [KhsController::class, 'index']);
    Route::post('khs', [KhsController::class, 'store']);
});
