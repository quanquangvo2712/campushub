<?php

use App\Http\Controllers\Api\CauLacBoApiController;
use App\Http\Controllers\Api\SuKienApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('caulacbo', CauLacBoApiController::class)->names('api.caulacbo');
Route::apiResource('sukien', SuKienApiController::class)->names('api.sukien');
