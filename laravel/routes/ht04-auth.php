<?php

use App\Http\Controllers\AuthWebController;
use Illuminate\Support\Facades\Route;

Route::post('/web/dang-ky', [AuthWebController::class, 'dangKy'])
    ->middleware('throttle:10,1')->name('ht04.auth.dang-ky');
Route::post('/web/dang-nhap', [AuthWebController::class, 'dangNhap'])
    ->middleware('throttle:30,1')->name('ht04.auth.dang-nhap');
Route::post('/web/dang-xuat', [AuthWebController::class, 'dangXuat'])
    ->name('ht04.auth.dang-xuat');
Route::post('/web/doi-mat-khau', [AuthWebController::class, 'doiMatKhau'])
    ->middleware('throttle:5,15')->block(30, 10)->name('ht04.auth.doi-mat-khau');
