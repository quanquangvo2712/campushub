<?php

use App\Http\Controllers\AdminClubController;
use App\Http\Controllers\ClubBanController;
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

// Club Manager: quản lý thành viên và ban – TODO: thêm ->middleware('auth') khi có Auth module
Route::prefix('manage/clubs')->name('manage.clubs.')->group(function () {

    // Quản lý thành viên
    Route::get('/{clubId}/members', [ClubMemberController::class, 'index'])
         ->name('members.index')
         ->where('clubId', '[0-9]+');

    Route::put('/{clubId}/members/{memberId}/role', [ClubMemberController::class, 'updateRole'])
         ->name('members.updateRole')
         ->where(['clubId' => '[0-9]+', 'memberId' => '[0-9]+']);

    Route::delete('/{clubId}/members/{memberId}', [ClubMemberController::class, 'destroy'])
         ->name('members.destroy')
         ->where(['clubId' => '[0-9]+', 'memberId' => '[0-9]+']);

    // Tiếp nhận thành viên mới vào CLB (UC7)
    Route::post('/{clubId}/members/onboard', [ClubBanController::class, 'onboard'])
         ->name('members.onboard')
         ->where('clubId', '[0-9]+');

    // Quản lý ban trực thuộc CLB
    Route::get('/{clubId}/bans', [ClubBanController::class, 'index'])
         ->name('bans.index')
         ->where('clubId', '[0-9]+');

    Route::post('/{clubId}/bans', [ClubBanController::class, 'store'])
         ->name('bans.store')
         ->where('clubId', '[0-9]+');

    Route::put('/{clubId}/bans/{banId}', [ClubBanController::class, 'update'])
         ->name('bans.update')
         ->where(['clubId' => '[0-9]+', 'banId' => '[0-9]+']);

    Route::delete('/{clubId}/bans/{banId}', [ClubBanController::class, 'destroy'])
         ->name('bans.destroy')
         ->where(['clubId' => '[0-9]+', 'banId' => '[0-9]+']);

    // Phân ban cho thành viên (sync)
    Route::put('/{clubId}/members/{memberId}/bans', [ClubBanController::class, 'syncMemberBans'])
         ->name('members.syncBans')
         ->where(['clubId' => '[0-9]+', 'memberId' => '[0-9]+']);
});

// Admin: quản trị CLB – TODO: thêm ->middleware(['auth', 'role:admin']) khi có Auth module
Route::prefix('admin/clubs')->name('admin.clubs.')->group(function () {
    Route::get('/', [AdminClubController::class, 'index'])->name('index');

    Route::patch('/{clubId}/toggle-status', [AdminClubController::class, 'toggleStatus'])
         ->name('toggleStatus')
         ->where('clubId', '[0-9]+');

    Route::patch('/{clubId}/approve', [AdminClubController::class, 'approve'])
         ->name('approve')
         ->where('clubId', '[0-9]+');
});

// TODO: thay bằng controller Auth khi hoàn thiện module đăng nhập
Route::get('/login', fn () => 'Trang đăng nhập đang phát triển')->name('login');