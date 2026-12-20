<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
    });

    Route::get('/login', function () {
        return view('auth.login');
        })->name('login');

        Route::get('/register', function () {
            return view('auth.register');
            })->name('register');

            Route::get('/dashboard', function () {
                return view('dashboard');
                })->middleware('auth')->name('dashboard');

                Route::get('/reports', function () {
                    return view('reports.index');
                    })->middleware('auth')->name('reports.index');

                    Route::get('/reports/create', function () {
                        return view('reports.create');
                        })->middleware('auth')->name('reports.create');