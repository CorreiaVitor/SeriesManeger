<?php

use App\Http\Controllers\EpisodesController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SeasonController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\Authenticator;
use Illuminate\Support\Facades\Route;

Route::resource('/series', SeriesController::class)
    ->except(['show']);
    // ->middleware(Authenticator::class);

Route::middleware(Authenticator::class)->group(function () {
    Route::get('/', function () {
        return redirect('/series');
    });

    Route::get('/seasons/{series}', [SeasonController::class, 'index'])->name('seasons');
    Route::get('/seasons/{season}/episodes', [EpisodesController::class, 'index'])->name('episodes');
    Route::post('/seasons/{season}/episodes', [EpisodesController::class, 'update'])->name('episodes.update');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login/salvar', [LoginController::class, 'store'])->name('login.store');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [UserController::class, 'create'])->name('user.register');
Route::post('/user/save', [UserController::class, 'store'])->name('user.store');
