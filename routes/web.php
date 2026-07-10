<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [UserController::class, 'userForm']);
Route::post('/', [UserController::class, 'userFormSubmit'])->name('user-form-submit');
