<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\NilaiController;

Route::get('/', [AuthController::class, 'loginView'])->name('login');

Route::post('/login', [AuthController::class, 'loginStore'])->name('login.store');

Route::get('/register', [AuthController::class, 'registerView'])->name('register');

Route::post('/register', [AuthController::class, 'registerStore'])->name('register.store');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/profile', [HomeController::class, 'profile'])->name('profile');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::controller(MahasiswaController::class)
    ->prefix('mahasiswa')
    ->group(function () {

        Route::get('/', 'index')->name('mahasiswa.index');

        Route::get('/create', 'create')->name('mahasiswa.create');

        Route::post('/store', 'store')->name('mahasiswa.store');

        Route::get('/show/{mahasiswa}', 'show')->name('mahasiswa.show');

        Route::get('/{mahasiswa}/edit', 'edit')->name('mahasiswa.edit');

        Route::put('/{mahasiswa}/update', 'update')->name('mahasiswa.update');

        Route::delete('/delete/{mahasiswa}', 'destroy')->name('mahasiswa.destroy');

});

Route::resource('nilai', NilaiController::class);