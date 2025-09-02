<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// IF on users page, go to UserController index method
//Route::resource('users', UserController::class);

Route::get('/', [UserController::class,'index'])->name('users.index');
Route::get('/create', [UserController::class,'create'])->name('users.create');
Route::post('/store', [UserController::class,'store'])->name('users.store');
Route::get('/{user}/edit', [UserController::class,'edit'])->name('users.edit');
Route::put('/{user}/update', [UserController::class,'update'])->name('users.update');
Route::delete('/{user}/delete', [UserController::class,'destroy'])->name('users.destroy');
Route::post('users/{user}/toggle-status', [UserController::class,'toggleStatus'])->name('users.toggleStatus');

