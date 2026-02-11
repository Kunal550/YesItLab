<?php

use App\Http\Controllers\AudioController;
use App\Http\Controllers\DistanceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('users',[UserController::class,'index'])->name('users.index');
Route::post('/store',[UserController::class,'store'])->name('users.store');
Route::get('edit/{id}',[UserController::class,'edit'])->name('users.edit');
Route::post('/update/{id}',[UserController::class,'update'])->name('users.update');
Route::get('/destroy/{id}',[UserController::class,'destroy'])->name('users.destroy');
Route::get('export-csv',[UserController::class,'exportCsv'])->name('export.csv');


Route::get('/audio-duration', [AudioController::class, 'create'])
    ->name('audio.form');

Route::post('/audio-duration', [AudioController::class, 'store'])
    ->name('audio.store');

    Route::get('/distance', [DistanceController::class, 'index'])
    ->name('distance.form');

Route::post('/distance', [DistanceController::class, 'calculate'])
    ->name('distance.calculate');


