<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\LecturersController;
use App\Http\Controllers\ResultsController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// Api route for student data and working for all HTTP request methods
Route::apiResource('students', StudentController::class);

// api routes for lecturers data
Route::apiResource('lecturers', LecturersController::class);

// Api route for results management
Route::apiResource('results', ResultsController::class);

// Api route for all courses and each student get to register for them and add the to their course form
Route::apiResource('courses', CoursesController::class);

// Login route
Route::apiResource('login', AuthController::class);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


