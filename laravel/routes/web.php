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
    return view('khach-hang.index');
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
])->middleware('throttle:30,1');

Route::post('/api/dang-xuat', [
    AuthController::class,
    'dangXuat'
]);

Route::get('/api/nguoi-dung', [
    AuthController::class,
    'nguoiDung'
]);


// HT03 - API doi mat khau ca nhan
Route::post('/api/doi-mat-khau', [
    AuthController::class,
    'doiMatKhau'
])->middleware('throttle:5,15')
  ->block(30, 10);

// HT03 - Trang doi mat khau
Route::get('/doi-mat-khau.html', function (
    \Illuminate\Http\Request $request
) {
    $user = $request->user();

    if (!$user) {
        return redirect('/dang-nhap.html')
            ->header('Cache-Control', 'no-store');
    }

    $vaiTro = $user->vaiTro?->ma_vai_tro;

    if (
        $user->trang_thai !== 'hoat_dong'
        || !in_array(
            $vaiTro,
            ['customer', 'kitchen', 'admin'],
            true
        )
    ) {
        abort(403);
    }

    return response()
        ->view('khach-hang.doi-mat-khau', [
            'vaiTro' => $vaiTro,
            'trangHienTai' => 'doi-mat-khau'
        ])
        ->header('Cache-Control', 'no-store, private');

})->name('doi-mat-khau');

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
// ===================================
// C7 BO SUNG - BAO VE TRANG QUAN TRI
// ===================================


require __DIR__ . '/ht04-crud.php';

Route::prefix('quan-tri')
    ->middleware(
        \App\Http\Middleware\QuanTriTrangMiddleware::class
    )
    ->group(function () {

        Route::get('/', function () {
            return redirect('/quan-tri/index.html');
        });

        Route::get('/thu-cong/{muc}', [\App\Http\Controllers\QuanTri\ThuCongController::class, 'xem'])
            ->where('muc', 'khung-gio|don-hang|thong-ke')->name('qt.thu-cong');
        Route::post('/thu-cong/khung-gio/them', [\App\Http\Controllers\QuanTri\ThuCongController::class, 'them'])->name('qt.thu-cong.them');
        Route::post('/thu-cong/khung-gio/hang-loat', [\App\Http\Controllers\QuanTri\ThuCongController::class, 'hangLoat'])->name('qt.thu-cong.hang-loat');
        Route::post('/thu-cong/khung-gio/{id}/sua', [\App\Http\Controllers\QuanTri\ThuCongController::class, 'sua'])->whereNumber('id')->name('qt.thu-cong.sua');
        Route::post('/thu-cong/khung-gio/{id}/trang-thai', [\App\Http\Controllers\QuanTri\ThuCongController::class, 'trangThai'])->whereNumber('id')->name('qt.thu-cong.trang-thai');

        Route::get('/{trang}.html', function ($trang) {
            return view('quan-tri.' . $trang, [
                'trangHienTai' => $trang,
            ]);
        })->where(
            'trang',
            'index|tuy-chon|tai-khoan|khung-gio|don-hang|thanh-toan|thong-ke'
        );
    });

 // ===================================
// C7 - TRANG GIAO DIEN KHACH HANG
// ===================================

// HT04-C - HTML server-side, giu nguyen cac API JSON
Route::get('/danh-sach.html', [ThucDonController::class, 'trangThucDon'])->name('ht04.thuc-don');
Route::get('/chi-tiet.html', [ThucDonController::class, 'trangChiTiet'])->name('ht04.chi-tiet');
Route::post('/web/gio-hang/them', [ThucDonController::class, 'themGioHtml'])->block(30, 10)->name('ht04.gio.them');

require __DIR__ . '/ht04-checkout.php';
require __DIR__ . '/ht04-tracking.php';

Route::get('/{trang}.html', function ($trang) {
    if ($trang === 'index') {
        return view('khach-hang.index', [
            'trangHienTai' => 'index',
        ]);
    }

    if ($trang === 'dang-nhap') {
        return view('khach-hang.dang-nhap', [
            'trangHienTai' => 'dang-nhap',
        ]);
    }

    if ($trang === 'dang-ky') {
        return view('khach-hang.dang-ky', [
            'trangHienTai' => 'dang-ky',
        ]);
    }

    if ($trang === 'gioi-thieu') {
        return view('khach-hang.gioi-thieu', [
            'trangHienTai' => 'gioi-thieu',
        ]);
    }

    if ($trang === 'lien-he') {
        return view('khach-hang.lien-he', [
            'trangHienTai' => 'lien-he',
        ]);
    }

    return view('khach-hang.' . $trang, [
        'trangHienTai' => $trang,
    ]);

})->where(
    'trang',
    'index|gioi-thieu|lien-he|dang-nhap|dang-ky'
);

// ===================================
// C7 - TRANG GIOI THIEU THANH VIEN
// ===================================

Route::get(
    '/thanhvien/{thanhVien}/gioithieu.html',
    function ($thanhVien) {
        return view(
            'thanhvien.' . $thanhVien . '.gioithieu'
        );
    }
)->where('thanhVien', 'ana|binh|han|trinh');

// ===================================
// C4 - API VA GIAO DIEN NHA BEP
// ===================================

Route::middleware(
    \App\Http\Middleware\NhaBepMiddleware::class
)->group(function () {


    Route::get('/bep.html', function () {
        return view('nha-bep.bep');
    });

    Route::get('/bep-thu-cong.html', [
        \App\Http\Controllers\NhaBepController::class, 'thuCong'
    ])->name('bep.thu-cong');
    Route::post('/web/bep/{id}/trang-thai', [
        \App\Http\Controllers\NhaBepController::class, 'capNhatThuCong'
    ])->whereNumber('id')->middleware('throttle:60,1')->name('bep.thu-cong.trang-thai');
    Route::post('/web/bep/{id}/thu-tien', [
        \App\Http\Controllers\NhaBepController::class, 'thuTienThuCong'
    ])->whereNumber('id')->middleware('throttle:30,1')->name('bep.thu-cong.thu-tien');

    Route::get('/chi-tiet-don-bep.html', function () {
        return view('nha-bep.chi-tiet-don-bep');
    });

    Route::prefix('api/bep')->group(function () {

        Route::get('/don-hang', [
            \App\Http\Controllers\NhaBepController::class,
            'danhSach'
        ]);
    Route::post('/don-hang/polling', [
            \App\Http\Controllers\NhaBepController::class,
            'polling'
        ]);

        Route::get('/don-hang/{id}', [
            \App\Http\Controllers\NhaBepController::class,
            'chiTiet'
        ])->whereNumber('id');

        Route::patch('/don-hang/{id}/trang-thai', [
            \App\Http\Controllers\NhaBepController::class,
            'capNhat'
        ])->whereNumber('id')->middleware('throttle:60,1');

    });
});

// C4 - Xac nhan thu tien mat

Route::post('/api/bep/don-hang/{id}/xac-nhan-thanh-toan', [
    \App\Http\Controllers\NhaBepController::class,
    'xacNhanThanhToan'
])->whereNumber('id')->middleware([
    \App\Http\Middleware\NhaBepMiddleware::class,
    'throttle:30,1'
]);


// ===================================
// C7 - API QUAN TRI TAI KHOAN
// ===================================

Route::prefix('api/admin')
    ->middleware(QuanTriMiddleware::class)
    ->group(function () {

        Route::get('/tai-khoan', [
            \App\Http\Controllers\QuanTri\TaiKhoanController::class,
            'danhSach'
        ]);

        Route::get('/tai-khoan/thong-ke', [
            \App\Http\Controllers\QuanTri\TaiKhoanController::class,
            'thongKe'
        ]);

        Route::get('/tai-khoan/{id}', [
            \App\Http\Controllers\QuanTri\TaiKhoanController::class,
            'chiTiet'
        ])->whereNumber('id');

        Route::post('/tai-khoan', [
            \App\Http\Controllers\QuanTri\TaiKhoanController::class,
            'them'
        ])->middleware('throttle:30,1');

        Route::put('/tai-khoan/{id}', [
            \App\Http\Controllers\QuanTri\TaiKhoanController::class,
            'capNhat'
        ])->whereNumber('id')
          ->middleware('throttle:30,1');

        Route::patch('/tai-khoan/{id}/trang-thai', [
            \App\Http\Controllers\QuanTri\TaiKhoanController::class,
            'capNhatTrangThai'
        ])->whereNumber('id')
          ->middleware('throttle:30,1');
    });

// ===================================
// C7 - API QUAN TRI KHUNG GIO
// ===================================

Route::prefix('api/admin')
    ->middleware(QuanTriMiddleware::class)
    ->group(function () {

        Route::get('/suat-nhan', [
            \App\Http\Controllers\QuanTri\SuatNhanController::class,
            'danhSach'
        ]);

        Route::get('/suat-nhan/thong-ke', [
            \App\Http\Controllers\QuanTri\SuatNhanController::class,
            'thongKe'
        ]);

        Route::get('/suat-nhan/{id}', [
            \App\Http\Controllers\QuanTri\SuatNhanController::class,
            'chiTiet'
        ])->whereNumber('id');

        Route::post('/suat-nhan', [
            \App\Http\Controllers\QuanTri\SuatNhanController::class,
            'them'
        ])->middleware('throttle:30,1');

        // HT03 - Tao khung gio hang loat
        Route::post('/suat-nhan/tao-hang-loat', [
            \App\Http\Controllers\QuanTri\SuatNhanController::class,
            'taoHangLoat'
        ])->middleware('throttle:5,1');

        Route::put('/suat-nhan/{id}', [
            \App\Http\Controllers\QuanTri\SuatNhanController::class,
            'capNhat'
        ])->whereNumber('id')
          ->middleware('throttle:30,1');

        Route::patch('/suat-nhan/{id}/trang-thai', [
            \App\Http\Controllers\QuanTri\SuatNhanController::class,
            'capNhatTrangThai'
        ])->whereNumber('id')
          ->middleware('throttle:30,1');
    });

// ===================================
// C7 - API QUAN TRI DON HANG
// ===================================

Route::prefix('api/admin')
    ->middleware(QuanTriMiddleware::class)
    ->group(function () {

        Route::get('/don-hang', [
            \App\Http\Controllers\QuanTri\DonHangController::class,
            'danhSach'
        ]);

        Route::get('/don-hang/thong-ke', [
            \App\Http\Controllers\QuanTri\DonHangController::class,
            'thongKe'
        ]);

        Route::get('/don-hang/{id}', [
            \App\Http\Controllers\QuanTri\DonHangController::class,
            'chiTiet'
        ])->whereNumber('id');

    });

// ===================================
// C7 - API QUAN TRI THANH TOAN
// ===================================

Route::prefix('api/admin')
    ->middleware(QuanTriMiddleware::class)
    ->group(function () {

        Route::get('/thanh-toan', [
            \App\Http\Controllers\QuanTri\ThanhToanController::class,
            'danhSach'
        ]);

        Route::get('/thanh-toan/thong-ke', [
            \App\Http\Controllers\QuanTri\ThanhToanController::class,
            'thongKe'
        ]);

        Route::get('/thanh-toan/{id}', [
            \App\Http\Controllers\QuanTri\ThanhToanController::class,
            'chiTiet'
        ])->whereNumber('id');

    });
// ===================================
// C7 - API DASHBOARD VA THONG KE
// ===================================

Route::prefix('api/admin')
    ->middleware(QuanTriMiddleware::class)
    ->group(function () {

        Route::get('/dashboard', [
            \App\Http\Controllers\QuanTri\ThongKeController::class,
            'dashboard'
        ]);

        Route::get('/thong-ke', [
            \App\Http\Controllers\QuanTri\ThongKeController::class,
            'baoCao'
        ]);

    });
// HT04-D - Form HTML va PRG cho tai khoan
require __DIR__ . '/ht04-auth.php';

// HT08 - Tra cuu don hang bang QR nhan mon

Route::post('/api/bep/qr-nhan-mon/tra-cuu', [
    \App\Http\Controllers\NhanMonQrController::class,
    'traCuu'
])->middleware([
    \App\Http\Middleware\NhaBepMiddleware::class,
    'throttle:30,1'
]);

// HT08 - Xac nhan giao mon bang QR

Route::post('/api/bep/qr-nhan-mon/xac-nhan', [
    \App\Http\Controllers\NhanMonQrController::class,
    'xacNhan'
])->middleware([
    \App\Http\Middleware\NhaBepMiddleware::class,
    'throttle:30,1'
]);
