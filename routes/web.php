<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

Route::get('/', function () {
    return redirect()->route('registrations.index');
});

Route::get('/registrations', [RegistrationController::class, 'index'])
    ->name('registrations.index');

Route::get('/register', [RegistrationController::class, 'create'])
    ->name('register');

Route::post('/register', [RegistrationController::class, 'store'])
    ->name('register.store');

Route::get('/registrations/search', [RegistrationController::class, 'search'])
    ->name('registrations.search');
