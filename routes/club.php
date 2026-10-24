<?php

use App\Http\Controllers\ClubController;
use App\Http\Controllers\ClubMemberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes – Module Câu Lạc Bộ
| File: routes/club.php  –  include từ bootstrap/app.php
|--------------------------------------------------------------------------
*/

// Sinh viên: xem danh sách & chi tiết CLB
Route::prefix('clubs')->name('clubs.')->group(function () {
    Route::get('/', [ClubController::class, 'index'])->name('index');

    Route::get('/{slug}', [ClubController::class, 'show'])->name('show')
         ->where('slug', '[a-z0-9\-]+');
});

// Club Manager: quản lý thành viên – TODO: thêm ->middleware('auth') khi có Auth module
Route::prefix('manage/clubs')->name('manage.clubs.')->group(function () {
    Route::get('/{clubId}/members', [ClubMemberController::class, 'index'])
         ->name('members.index')
         ->where('clubId', '[0-9]+');

    Route::put('/{clubId}/members/{memberId}/role', [ClubMemberController::class, 'updateRole'])
         ->name('members.updateRole')
         ->where(['clubId' => '[0-9]+', 'memberId' => '[0-9]+']);

    Route::delete('/{clubId}/members/{memberId}', [ClubMemberController::class, 'destroy'])
         ->name('members.destroy')
         ->where(['clubId' => '[0-9]+', 'memberId' => '[0-9]+']);
});

// TODO: thay bằng controller Auth khi hoàn thiện module đăng nhập
Route::get('/login', fn () => 'Trang đăng nhập đang phát triển')->name('login');