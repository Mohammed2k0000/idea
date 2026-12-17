<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\StepController;

use App\Http\Controllers\IdeaImagaController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/totalideas', [IdeaController::class, 'index'])->name('ideas.index');
    Route::get('/idea/{id}', [IdeaController::class, 'show'])->name('ideas.show');
    Route::delete('/idea/{id}', [IdeaController::class, 'destroy'])->name('ideas.destroy');
    Route::patch('/idea/{id}/edit', [IdeaController::class, 'update'])->name('ideas.update');
    Route::delete('/idea/{id}/image', [IdeaImagaController::class, 'deleteImage'])->name('ideas.deleteImage');

    Route::post('/ideas', [IdeaController::class, 'store'])->name('ideas.store');
    Route::patch('/steps/{step}', [StepController::class, 'update'])->name('steps.update');
    Route::get('/profile', [RegisterUserController::class, 'showProfile'])->name('profile.show');

    Route::patch('/profile/{user}', [RegisterUserController::class, 'update'])->name('profile.update');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterUserController::class, 'index'])->name('register');
    Route::post('/register', [RegisterUserController::class, 'store'])->name('register.store');
    Route::get('/login', [SessionsController::class, 'index'])->name('login');
    Route::post('/login', [SessionsController::class, 'store'])->name('login.store');
});

Route::post('/logout', [SessionsController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
