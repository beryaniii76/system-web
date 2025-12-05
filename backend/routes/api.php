<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/student/login', [AuthController::class, 'studentLogin']);
Route::post('/organization/login', [AuthController::class, 'organizationLogin']);
