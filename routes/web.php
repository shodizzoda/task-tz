<?php

use App\Http\Controllers\AnswerApplicationController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Models\Application;
use Illuminate\Support\Facades\Route;


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/', [MainController::class, 'main'])->name('main');
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');
    Route::resource('applications', ApplicationController::class);

    Route::get('applications/{application}/answer', [AnswerApplicationController::class, 'create'])->middleware('role')->name('answers.create');
    Route::post('applications/{application}/answer', [AnswerApplicationController::class, 'store'])->middleware('role')->name('answers.store');
});


require __DIR__ . '/auth.php';
