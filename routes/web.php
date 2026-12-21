<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
    });

    Route::get('/login', function () {
        return view('auth.login');
        });

        Route::get('/register', function () {
            return view('auth.register');
            });

            Route::get('/dashboard', function () {
                return view('dashboard');
                });

                Route::resource('students', StudentController::class);
Route::get('/headteacher/dashboard', [App\Http\Controllers\HeadTeacherController::class, 'dashboard'])->name('headteacher.dashboard');

use App\Http\Controllers\PortalController;
Route::get('/portal',[PortalController::class,'index']);
Route::post('/portal/student',[PortalController::class,'store']);
Route::post('/portal/attachment',[PortalController::class,'attachment']);
Route::get('/portal/report/{id}',[PortalController::class,'report']);
