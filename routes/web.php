<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::fallback(function () {
    return redirect('/'); // Specify your redirect path here
});

Route::get('/',function () {
    return Inertia::render('Dashboard');
});

Route::get('/login',function () {
    return redirect('/');
})->name('login');