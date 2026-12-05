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

// C6 BO SUNG
// Tim kiem, loc, sap xep va phan trang
Route::get('/api/mon-an/tim-kiem', [
    ThucDonController::class,
    'timKiem'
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

// ===================================
// C6 - API QUAN TRI DANH MUC
// ===================================

Route::prefix('api/admin')
    ->middleware(QuanTriMiddleware::class)
    ->group(function () {

        Route::get('/danh-muc', [
            \App\Http\Controllers\QuanTri\DanhMucController::class,
            'danhSach'
        ]);

        Route::get('/danh-muc/{id}', [
            \App\Http\Controllers\QuanTri\DanhMucController::class,
            'chiTiet'
        ])->whereNumber('id');

        Route::post('/danh-muc', [
            \App\Http\Controllers\QuanTri\DanhMucController::class,
            'them'
        ]);

        Route::put('/danh-muc/{id}', [
            \App\Http\Controllers\QuanTri\DanhMucController::class,
            'capNhat'
        ])->whereNumber('id');

        Route::delete('/danh-muc/{id}', [
            \App\Http\Controllers\QuanTri\DanhMucController::class,
            'xoa'
        ])->whereNumber('id');

    });

// ===================================
// C6 - API QUAN TRI MON AN
// ===================================

Route::prefix('api/admin')
    ->middleware(QuanTriMiddleware::class)
    ->group(function () {

        Route::get('/mon-an', [
            \App\Http\Controllers\QuanTri\MonController::class,
            'danhSach'
        ]);

        Route::get('/mon-an/du-lieu-bieu-mau', [
            \App\Http\Controllers\QuanTri\MonController::class,
            'duLieuBieuMau'
        ]);

        Route::get('/mon-an/{id}', [
            \App\Http\Controllers\QuanTri\MonController::class,
            'chiTiet'
        ])->whereNumber('id');

        Route::post('/mon-an', [
            \App\Http\Controllers\QuanTri\MonController::class,
            'them'
        ]);

        Route::put('/mon-an/{id}', [
            \App\Http\Controllers\QuanTri\MonController::class,
            'capNhat'
        ])->whereNumber('id');

        Route::delete('/mon-an/{id}', [
            \App\Http\Controllers\QuanTri\MonController::class,
            'xoa'
        ])->whereNumber('id');

    });

// ===================================
// C6 - API QUAN TRI NHOM TUY CHON
// VA LUA CHON
// ===================================

Route::prefix('api/admin')
    ->middleware(QuanTriMiddleware::class)
    ->group(function () {

        // NHOM TUY CHON

        Route::get('/nhom-tuy-chon', [
            \App\Http\Controllers\QuanTri\NhomTuyChonController::class,
            'danhSach'
        ]);

        Route::get('/nhom-tuy-chon/du-lieu-bieu-mau', [
            \App\Http\Controllers\QuanTri\NhomTuyChonController::class,
            'duLieuBieuMau'
        ]);

        Route::get('/nhom-tuy-chon/{id}', [
            \App\Http\Controllers\QuanTri\NhomTuyChonController::class,
            'chiTiet'
        ])->whereNumber('id');

        Route::post('/nhom-tuy-chon', [
            \App\Http\Controllers\QuanTri\NhomTuyChonController::class,
            'them'
        ]);

        Route::put('/nhom-tuy-chon/{id}', [
            \App\Http\Controllers\QuanTri\NhomTuyChonController::class,
            'capNhat'
        ])->whereNumber('id');

        Route::delete('/nhom-tuy-chon/{id}', [
            \App\Http\Controllers\QuanTri\NhomTuyChonController::class,
            'xoa'
        ])->whereNumber('id');

        // LUA CHON

        Route::get('/tuy-chon', [
            \App\Http\Controllers\QuanTri\TuyChonController::class,
            'danhSach'
        ]);

        Route::get('/tuy-chon/{id}', [
            \App\Http\Controllers\QuanTri\TuyChonController::class,
            'chiTiet'
        ])->whereNumber('id');

        Route::post('/tuy-chon', [
            \App\Http\Controllers\QuanTri\TuyChonController::class,
            'them'
        ]);

        Route::put('/tuy-chon/{id}', [
            \App\Http\Controllers\QuanTri\TuyChonController::class,
            'capNhat'
        ])->whereNumber('id');

        Route::delete('/tuy-chon/{id}', [
            \App\Http\Controllers\QuanTri\TuyChonController::class,
            'xoa'
        ])->whereNumber('id');

    });
