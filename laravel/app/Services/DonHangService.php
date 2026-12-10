<?php

namespace App\Services;

use App\Models\DonHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class DonHangService
{
    public function __construct(
        protected GioHangService $gioHangService,
        protected SuatNhanService $suatNhanService
    ) {}

    // =========================================
    // 1. TẠO ĐƠN HÀNG MỚI
    // =========================================

    public function taoDon(
        Request $request,
        array $duLieu
    ): array
    {
        $nguoiDung = $request->user();

        // Chưa kích hoạt MoMo
        if (
            $duLieu['phuong_thuc_thanh_toan'] === 'momo'
            && (
                !config('services.momo.enabled')
                || !app()->environment('testing')
            )
        ) {
            throw ValidationException::withMessages([
                'phuong_thuc_thanh_toan' => [
                    'Thanh toán MoMo chưa được kích hoạt.'
                ]
            ]);
        }

        // Lấy giỏ hàng từ Session
        $gioHang = $this->gioHangService
            ->layGioHang($request);

        if (empty($gioHang)) {
            throw ValidationException::withMessages([
                'gio_hang' => [
                    'Giỏ hàng đang trống.'
                ]
            ]);
        }

        $donHang = DB::transaction(function () use (
            $nguoiDung,
            $duLieu,
            $gioHang
        ) {
            // Khóa khung giờ và kiểm tra sức chứa
            $suatNhan = $this->suatNhanService
                ->khoaVaKiemTra(
                    (int) $duLieu['suat_nhan_id']
                );

            // Tính lại toàn bộ giá từ CSDL
            $danhSachMon = [];
            $tongTien = 0;

            foreach ($gioHang as $dong) {
                $chiTiet = $this->gioHangService
                    ->tinhDong($dong);

                $danhSachMon[] = $chiTiet;

                $tongTien += $chiTiet['thanh_tien'];
            }

            // HT08 - Tinh han thanh toan noi bo
            $hanThanhToan = null;

            if ($duLieu['phuong_thuc_thanh_toan'] === 'momo') {
                $gioNhan = \Carbon\CarbonImmutable::parse(
                    $suatNhan->ngay_nhan->format('Y-m-d')
                    . ' ' . $suatNhan->gio_bat_dau,
                    'Asia/Ho_Chi_Minh'
                );

                $hanThanhToan = app(
                    ChinhSachThanhToanService::class
                )->hanThanhToan(
                    now()->toImmutable(),
                    $gioNhan
                )->setTimezone(config('app.timezone'));
            }

            // Tạo mã đơn hàng
            $maDon = 'CB-'
                . now('Asia/Ho_Chi_Minh')->format('Ymd')
                . '-'
                . Str::upper(Str::random(12));

            // Lưu thông tin đơn hàng
            $don = DonHang::create([
                'ma_don' => $maDon,

                'nguoi_dung_id' => $nguoiDung->id,

                'suat_nhan_id' => $suatNhan->id,

                'hinh_thuc_nhan' =>
                    $duLieu['hinh_thuc_nhan'],

                'vi_tri_giao' =>
                    $duLieu['hinh_thuc_nhan'] === 'giao_tan_noi'
                        ? $duLieu['vi_tri_giao']
                        : null,

                'ghi_chu' => $duLieu['ghi_chu'] ?? null,

                'tong_tien' => $tongTien,

                'phuong_thuc_thanh_toan' =>
                    $duLieu['phuong_thuc_thanh_toan'],

                'trang_thai_thanh_toan' =>
                    'chua_thanh_toan',

                'han_thanh_toan' => $hanThanhToan,

                'trang_thai' => 'moi'
            ]);

            // Lưu từng món trong đơn hàng
            foreach ($danhSachMon as $mon) {

                $chiTietDon = $don->chiTietDon()->create([
                    'mon_id' => $mon['mon_id'],

                    'ten_mon' => $mon['ten'],

                    'so_luong' => $mon['so_luong'],

                    'gia_mon' => $mon['gia'],

                    'gia_tuy_chon' =>
                        $mon['gia_tuy_chon'],

                    'don_gia' => $mon['don_gia'],

                    'thanh_tien' => $mon['thanh_tien'],

                    'ghi_chu' => $mon['ghi_chu']
                ]);

                // Lưu tùy chọn tại thời điểm đặt
                foreach ($mon['tuy_chon'] as $tuyChon) {

                    $chiTietDon
                        ->chiTietTuyChon()
                        ->create([
                            'tuy_chon_id' =>
                                $tuyChon['id'],

                            'ten_tuy_chon' =>
                                $tuyChon['ten'],

                            'gia_cong_them' =>
                                $tuyChon['gia_cong_them']
                        ]);
                }
            }

            // Lưu lịch sử trạng thái ban đầu
            $don->lichSuTrangThai()->create([
                'nguoi_dung_id' => $nguoiDung->id,

                'trang_thai_cu' => null,

                'trang_thai_moi' => 'moi',

                'ghi_chu' => 'Khách hàng tạo đơn mới.'
            ]);

            // Giữ một suất trong khung giờ
            $suatNhan->increment('so_don_da_dat');

            // HT08 - Tao ban ghi thanh toan trong Transaction
            if ($don->phuong_thuc_thanh_toan === 'momo') {
                app(ThanhToanSandboxService::class)
                    ->taoYeuCauNoiBo($don->id);
            }

            // Trả thông tin đơn hàng
            return $don->load([
                'suatNhan',
                'chiTietDon.chiTietTuyChon',
                'lichSuTrangThai'
            ]);

        }, 3);

        // Chỉ xóa giỏ sau khi Transaction thành công
        $request->session()->forget('gio_hang');

        return $donHang->toArray();
    }

    // =========================================
    // 2. XEM DANH SÁCH ĐƠN HÀNG CỦA KHÁCH
    // =========================================

    public function danhSachCuaToi(
        Request $request
    ): array
    {
        return DonHang::where(
            'nguoi_dung_id',
            $request->user()->id
        )->with('suatNhan')
            ->orderByDesc('id')
            ->get()
            ->toArray();
    }

    // =========================================
    // 3. KIỂM TRA QUYỀN SỞ HỮU ĐƠN HÀNG
    // =========================================

    private function timDon(
        Request $request,
        int $id,
        bool $khoa = false
    ): DonHang
    {
        $query = DonHang::whereKey($id)
            ->where(
                'nguoi_dung_id',
                $request->user()->id
            );

        if ($khoa) {
            $query->lockForUpdate();
        }

        $don = $query->first();

        if (!$don) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đơn hàng.',
                    'errors' => (object) []
                ], 404)
            );
        }

        return $don;
    }

    // =========================================
    // 4. XEM CHI TIẾT ĐƠN HÀNG
    // =========================================

    public function chiTiet(
        Request $request,
        int $id
    ): array
    {
        $don = $this->timDon($request, $id);

        return $don->load([
            'suatNhan',
            'chiTietDon.chiTietTuyChon',
            'lichSuTrangThai'
        ])->toArray();
    }

    // =========================================
    // 5. XEM TRẠNG THÁI THANH TOÁN
    // =========================================

    public function trangThaiThanhToan(
        Request $request,
        int $id
    ): array
    {
        $don = $this->timDon($request, $id);

        return [
            'id' => $don->id,

            'ma_don' => $don->ma_don,

            'tong_tien' => $don->tong_tien,

            'phuong_thuc_thanh_toan' =>
                $don->phuong_thuc_thanh_toan,

            'trang_thai_thanh_toan' =>
                $don->trang_thai_thanh_toan,

            'han_thanh_toan' =>
                $don->han_thanh_toan,

            'trang_thai' => $don->trang_thai
        ];
    }

    // =========================================
    // 6. HỦY ĐƠN HÀNG
    // =========================================

    public function huy(
        Request $request,
        int $id
    ): array
    {
        return DB::transaction(function () use (
            $request,
            $id
        ) {
            // Khóa đơn để tránh hủy nhiều lần
            $don = $this->timDon(
                $request,
                $id,
                true
            );

            // Chỉ cho phép hủy đơn mới
            if ($don->trang_thai !== 'moi') {
                throw ValidationException::withMessages([
                    'trang_thai' => [
                        'Chỉ được hủy đơn hàng ở trạng thái mới.'
                    ]
                ]);
            }

            // Chưa xử lý hoàn tiền và đối soát MoMo
            if (
                $don->phuong_thuc_thanh_toan !== 'tien_mat'
                || $don->trang_thai_thanh_toan !== 'chua_thanh_toan'
            ) {
                throw ValidationException::withMessages([
                    'thanh_toan' => [
                        'Đơn hàng cần được xử lý thanh toán trước khi hủy.'
                    ]
                ]);
            }

            // Khóa khung giờ nhận món
            $suatNhan = $don->suatNhan()
                ->lockForUpdate()
                ->first();

            if (
                !$suatNhan
                || $suatNhan->so_don_da_dat < 1
            ) {
                throw ValidationException::withMessages([
                    'suat_nhan_id' => [
                        'Dữ liệu sức chứa khung giờ không hợp lệ.'
                    ]
                ]);
            }

            // Lưu trạng thái trước khi hủy
            $trangThaiCu = $don->trang_thai;

            // Cập nhật trạng thái đơn
            $don->trang_thai = 'da_huy';
            $don->save();

            // Hoàn trả đúng một suất
            $suatNhan->decrement('so_don_da_dat');

            // Ghi lịch sử hủy đơn
            $don->lichSuTrangThai()->create([
                'nguoi_dung_id' =>
                    $request->user()->id,

                'trang_thai_cu' =>
                    $trangThaiCu,

                'trang_thai_moi' =>
                    'da_huy',

                'ghi_chu' =>
                    'Khách hàng hủy đơn.'
            ]);

            return $don->load([
                'suatNhan',
                'chiTietDon.chiTietTuyChon',
                'lichSuTrangThai'
            ])->toArray();

        }, 3);
    }
}