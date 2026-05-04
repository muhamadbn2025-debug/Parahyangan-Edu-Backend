<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/enroll', [EnrollmentController::class, 'enroll']);



Route::get('/courses', [CourseController::class, 'allCourses']);

Route::middleware('auth:sanctum')->group(function () {
  Route::get('/my-courses', [CourseController::class, 'myCourses']);
  Route::post('/buy-course', [CourseController::class, 'buy']);
  Route::delete('/my-courses/{id}', [CourseController::class, 'remove']);
  Route::put('/my-courses/{id}', [CourseController::class, 'update']);
  Route::get('/auth/me', [AuthController::class, 'me']);
  Route::get('/my-courses-all', [CourseController::class, 'myCoursesAll']);
  Route::get('/users', [UserController::class, 'index']);
  Route::get('/users/{id}', [UserController::class, 'show']);
});