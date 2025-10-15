<?php

use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(GoogleController::class)->name('google.')->group( function(){
    Route::get('/auth/redirect', 'redirecToGoogle')->name('redirec');
    Route::get('/auth/callback', 'handleCallback')->name('callback');
});



require __DIR__ . '/auth.php';
