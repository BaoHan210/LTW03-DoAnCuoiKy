<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ThucDonController;
use App\Http\Controllers\GioHangController;
use App\Http\Controllers\SuatNhanController;
use App\Http\Controllers\DonHangController;
use App\Http\Controllers\AnhMonController;

use App\Http\Middleware\KhachHangMiddleware;
use App\Http\Middleware\QuanTriMiddleware;

Route::get('/', function () {
    return view('welcome');
});

// ===================================
// API TÀI KHOẢN
// ===================================

Route::post('/api/dang-ky', [
    AuthController::class,
    'dangKy'
])->middleware('throttle:10,1');

Route::post('/api/dang-nhap', [
    AuthController::class,
    'dangNhap'
])->middleware('throttle:5,1');

Route::post('/api/dang-xuat', [
    AuthController::class,
    'dangXuat'
]);

Route::get('/api/nguoi-dung', [
    AuthController::class,
    'nguoiDung'
]);

// ===================================
// API THỰC ĐƠN
// ===================================

Route::get('/api/danh-muc', [
    ThucDonController::class,
    'danhMuc'
]);

Route::get('/api/mon-an', [
    ThucDonController::class,
    'danhSach'
]);

Route::get('/api/mon-an/{id}', [
    ThucDonController::class,
    'chiTiet'
])->whereNumber('id');

// ===================================
// API GIỎ HÀNG
// ===================================

Route::get('/api/gio-hang', [
    GioHangController::class,
    'xem'
])->block(30, 10);

Route::post('/api/gio-hang', [
    GioHangController::class,
    'them'
])->block(30, 10);

Route::put('/api/gio-hang/{id}', [
    GioHangController::class,
    'capNhat'
])->whereUuid('id')->block(30, 10);

Route::delete('/api/gio-hang/{id}', [
    GioHangController::class,
    'xoa'
])->whereUuid('id')->block(30, 10);

// ===================================
// API KHUNG GIỜ NHẬN MÓN
// ===================================

Route::get('/api/suat-nhan', [
    SuatNhanController::class,
    'danhSach'
]);

// ===================================
// API ĐẶT HÀNG
// ===================================

Route::post('/api/don-hang', [
    DonHangController::class,
    'tao'
])->middleware(KhachHangMiddleware::class)
    ->block(30, 10);

// ===================================
// API XEM VÀ HỦY ĐƠN HÀNG
// ===================================

Route::get('/api/don-hang-cua-toi', [
    DonHangController::class,
    'danhSachCuaToi'
])->middleware(KhachHangMiddleware::class);

Route::get('/api/don-hang/{id}', [
    DonHangController::class,
    'chiTiet'
])->whereNumber('id')
    ->middleware(KhachHangMiddleware::class);

Route::get('/api/don-hang/{id}/thanh-toan', [
    DonHangController::class,
    'trangThaiThanhToan'
])->whereNumber('id')
    ->middleware(KhachHangMiddleware::class);

Route::post('/api/don-hang/{id}/huy', [
    DonHangController::class,
    'huy'
])->whereNumber('id')
    ->middleware(KhachHangMiddleware::class)
    ->block(30, 10);

// ===================================
// API UPLOAD VÀ HIỂN THỊ ẢNH
// ===================================

Route::post('/api/admin/mon-an/{id}/hinh-anh', [
    AnhMonController::class,
    'capNhat'
])->whereNumber('id')
    ->middleware([
        QuanTriMiddleware::class,
        'throttle:10,1'
    ]);

Route::get('/api/anh-mon/{ten}', [
    AnhMonController::class,
    'hienThi'
]);