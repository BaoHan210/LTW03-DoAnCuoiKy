<?php

use App\Http\Controllers\GioHangWebController;
use App\Http\Middleware\KhachHangTrangMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/gio-hang.html', [GioHangWebController::class, 'xem'])->block(30, 10)->name('ht04.gio.xem');
Route::put('/web/gio-hang/{id}', [GioHangWebController::class, 'capNhat'])->whereUuid('id')->block(30, 10)->name('ht04.gio.cap-nhat');
Route::get('/web/gio-hang/{id}/xac-nhan-xoa', [GioHangWebController::class, 'xacNhanXoa'])->whereUuid('id')->block(30, 10)->name('ht04.gio.xac-nhan-xoa');
Route::delete('/web/gio-hang/{id}', [GioHangWebController::class, 'xoa'])->whereUuid('id')->block(30, 10)->name('ht04.gio.xoa');
Route::middleware(KhachHangTrangMiddleware::class)->group(function () {
    Route::get('/dat-hang.html', [GioHangWebController::class, 'trangDatHang'])->block(30, 10)->name('ht04.dat-hang');
    Route::post('/web/dat-hang', [GioHangWebController::class, 'datHang'])->block(30, 10)->name('ht04.dat-hang.tao');
});
