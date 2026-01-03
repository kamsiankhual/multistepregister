<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/register/step1',[RegisteredUserController::class,'createstep1'])->name('register.step1');
Route::post('/register/step1',[RegisteredUserController::class,'storestep1'])->name('register.storestep1');

Route::get('/register/step2',[RegisteredUserController::class,'createstep2'])->name('register.step2');
Route::post('/register/step2',[RegisteredUserController::class,'storestep2'])->name('register.storestep2');

Route::get('/register/step3',[RegisteredUserController::class,'createstep3'])->name('register.step3');
Route::post('/register/step3',[RegisteredUserController::class,'storestep3'])->name('register.storestep3');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
