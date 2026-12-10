<?php

use App\Http\Controllers\DonHangWebController;
use App\Http\Middleware\KhachHangTrangMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(KhachHangTrangMiddleware::class)->group(function () {
    Route::get('/theo-doi-don.html', [DonHangWebController::class, 'xem'])->name('ht04.don.xem');
    Route::get('/web/don-hang/{id}/xac-nhan-huy', [DonHangWebController::class, 'xacNhanHuy'])->whereNumber('id')->name('ht04.don.xac-nhan-huy');
    Route::post('/web/don-hang/{id}/huy', [DonHangWebController::class, 'huy'])->whereNumber('id')->block(30, 10)->name('ht04.don.huy');
});
