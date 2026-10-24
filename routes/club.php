<?php

use App\Http\Controllers\ClubController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes – Module Câu Lạc Bộ (Sinh viên)
| File: routes/club.php
| Được include từ bootstrap/app.php hoặc RouteServiceProvider
|--------------------------------------------------------------------------
*/

Route::prefix('clubs')->name('clubs.')->group(function () {
    // Danh sách CLB (tìm kiếm + lọc thể loại)
    Route::get('/', [ClubController::class, 'index'])->name('index');

    // Trang chi tiết CLB theo slug (phải đặt SAU các route cố định để tránh xung đột)
    Route::get('/{slug}', [ClubController::class, 'show'])->name('show')
         ->where('slug', '[a-z0-9\-]+'); // Regex: chỉ cho phép slug hợp lệ
});

Route::get('/login', fn () => 'Trang đăng nhập đang phát triển')->name('login');