<?php

use App\Http\Controllers\CreateController;
use App\Http\Controllers\ComputeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sample', function () {
    return view('home');
})->name('home');

Route::get('/assignment-1', function () {
    return view('assignment-1');
});

Route::get('/create', [CreateController::class, 'index']);

Route::prefix('user')->group(function () {

    Route::get('/{id}', [CreateController::class, 'user']);

    Route::get('/modify/{id}', [CreateController::class, 'userEdit'])
        ->name('userEdit');

});

Route::get('/dashboard', [CreateController::class, 'dashboard']);

Route::get('/calculate', [ComputeController::class, 'index']);

Route::post('/calculate', [ComputeController::class, 'compute'])
    ->name('calculate.submit');

Route::get('/try', [UserController::class, 'addUsers']);

Route::post('/users/add', [UserController::class, 'addUser'])->name('add');
Route::get('/users/all', [UserController::class, 'getAllUsers'])->name('user.list');
Route::get('/users', [UserController::class, 'index']);

Route::fallback([CreateController::class, 'fallback']);

