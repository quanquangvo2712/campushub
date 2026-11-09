<?php

use App\Http\Controllers\CauLacBoController;
use App\Http\Controllers\SuKienController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::resource('caulacbo', CauLacBoController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->whereNumber('caulacbo');

Route::post('sukien/bulk', [SuKienController::class, 'bulk'])->name('sukien.bulk');
Route::get('sukien/{id}/diem-danh', [SuKienController::class, 'attendance'])->whereNumber('id')->name('sukien.attendance');
Route::get('sukien/{id}', [SuKienController::class, 'show'])->whereNumber('id')->name('sukien.show');

Route::resource('sukien', SuKienController::class)->except('show');
