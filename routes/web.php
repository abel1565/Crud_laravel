<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PhonesController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/datatable', [UserController::class, 'index'])->name('datatable.index');
    Route::post('/datatable', [UserController::class, 'store'])->name('datatable.store');
    Route::get('/datatable/{id}', [UserController::class, 'show'])->name('datatable.show');
    Route::patch('/datatable/{id}', [UserController::class, 'update'])->name('datatable.update');
    Route::delete('/datatable/{id}', [UserController::class, 'destroy'])->name('datatable.destroy');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('/users/edit/{id}',[UserController::class,'edit'])->name('users.edit');
});

Route::middleware('auth')->group(function () {
    Route::get('/phone/{id}',[PhonesController::class,'create'])->name('phone.form');
    Route::post('/phone/user/{id}',[PhonesController::class,'store'])->name('phone.store');
    Route::delete('/phone/delete/{id}',[PhonesController::class,'destroy'])->name('phone.destroy');
    

});
require __DIR__.'/auth.php';
