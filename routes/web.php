<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('home');})->name('home');

Route::get('/login', [AuthController::class,'login'])->name('login');
Route::get('/logout', [AuthController::class,'logout'])->name('logout');
Route::get('/onlyAdmins', [AuthController::class,'onlyAdmins'])->name('onlyAdmins');
