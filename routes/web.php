<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
Route::get('/login',[UserController::class,'login'])->name('login');
Route::post('/login',[UserController::class,'loginProcess'])->name('login');
Route::get('/', function () {
    return view('index');
})->name('index');
Route::resource('categories', 'App\Http\Controllers\CategoryController');
Route::resource('priority_levels', 'App\Http\Controllers\PriorityLevelController');
Route::resource('roles', 'App\Http\Controllers\RoleController');
