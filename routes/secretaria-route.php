<?php

use App\Http\Controllers\Escola\EscolaController;
use App\Http\Controllers\Secretaria\SecretariaController;
use App\Http\Middleware\CheckSecretariaAuth;
use App\Http\Middleware\CheckSecretariaGuest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('secretaria')->group(function () {
    Route::middleware([CheckSecretariaGuest::class])->group(function () {
        Route::view('/login', 'secretaria.login')->name('secretaria.login.view');
        Route::post('/login', [SecretariaController::class, 'login'])->name('secretaria.login.post');
        Route::view('/register', 'secretaria.register')->name('secretaria.register');
        Route::post('/register', [SecretariaController::class, 'register'])->name('secretaria.store');
    });
    Route::middleware([CheckSecretariaAuth::class])->group(function () {
        Route::get('/home', [SecretariaController::class, 'home'])->name('secretaria.home');
        Route::get('/logout', [SecretariaController::class, 'logout'])->name('secretaria.logout');
        Route::get('/profile', [SecretariaController::class, 'profile'])->name('secretaria.profile');
        Route::get('/edit', [SecretariaController::class, 'edit'])->name('secretaria.edit');
        Route::post('/edit', [SecretariaController::class, 'update'])->name('secretaria.update');
    });



    // Route::view('/{id}', 'secretaria.show')->name('secretaria.show');
    // Route::get('/{id}', [SecretariaController::class, 'show'])->name('secretaria.show');
    Route::put('/{id}', [SecretariaController::class, 'update'])->name('secretaria.update');
    Route::delete('/{id}', [SecretariaController::class, 'destroy'])->name('secretaria.destroy');

    Route::prefix('escola')->middleware('auth:secretaria')->group(function () {
        Route::get('/', [EscolaController::class, 'index'])->name('escola.index');
        Route::get('/criar', [EscolaController::class, 'create'])->name('escola.create');
        Route::post('/criar', [EscolaController::class, 'store'])->name('escola.store');
        Route::get('/{word}', [EscolaController::class, 'show'])->name('escola.show');
        Route::get('/{id}/editar', [EscolaController::class, 'edit'])->name('escola.edit');
        Route::put('/{id}', [EscolaController::class, 'update'])->name('escola.update');
        Route::delete('/{id}', [EscolaController::class, 'destroy'])->name('escola.destroy');
        Route::post('/status/{id}', [EscolaController::class, 'changeStatus'])->name('escola.status');
        Route::get('secretaria/{id}/escolas', [EscolaController::class, 'getAllBySecretaryId'])->name('escola.by_secretary');
    });
});
