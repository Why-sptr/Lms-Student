<?php

use App\Http\Controllers\Api\AssignmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api,teacher-api,admin-api')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:api')->group(function () {
    Route::get('/courses', [CourseController::class, 'index'])->name('api.courses.index');
    Route::get('/courses/{courseClassId}', [CourseController::class, 'show'])->name('api.courses.show');

    Route::middleware('audit_assignment_api')->group(function () {
        Route::get('/assignments', [AssignmentController::class, 'index'])->name('api.assignments.index');
        Route::get('/assignments/{assignmentId}', [AssignmentController::class, 'show'])->name('api.assignments.show');
        Route::get('/assignments/{assignmentId}/work', [AssignmentController::class, 'submitForm'])->name('api.assignments.work');
        Route::post('/assignments/{assignmentId}/submit', [AssignmentController::class, 'submit'])->name('api.assignments.submit');
        Route::put('/assignments/{assignmentId}/submission', [AssignmentController::class, 'update'])->name('api.assignments.submission.update');
        Route::delete('/assignments/{assignmentId}/submission', [AssignmentController::class, 'destroySubmission'])->name('api.assignments.submission.destroy');
    });
});
