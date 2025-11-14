<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

// Home Page
Route::get('/', WelcomeController::class)->name('home');

// CRUD Students
Route::resource('students', StudentController::class);

// Settings
Route::view('/settings','settings.profile')->name('settings');
Route::view('/settings/password', 'settings.password')->name('password');