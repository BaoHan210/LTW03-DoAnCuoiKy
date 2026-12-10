<?php

namespace App\Services;

use App\Models\ThanhToan;
use App\Models\DonHang;
use Illuminate\Support\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;

class QuanTriThanhToanService
{
    // 1. Chuan hoa du lieu giao dich
    private function duLieu(ThanhToan $tt): array
    {
        $don = $tt->donHang;

        return [
            'id' => $tt->id,

            'don_hang_id' => $tt->don_hang_id,

            'ma_yeu_cau' => $tt->ma_yeu_cau,

            'ma_don_momo' => $tt->ma_don_momo,

            'ma_giao_dich_momo' =>
                $tt->ma_giao_dich_momo,

            'cong_thanh_toan' =>
                $tt->cong_thanh_toan,

            'so_tien' => $tt->so_tien,

            'trang_thai' => $tt->trang_thai,

            'ma_ket_qua' => $tt->ma_ket_qua,

            'thoi_gian_thanh_toan' =>
                $tt->thoi_gian_thanh_toan
                    ?->toIso8601String(),

            'created_at' =>
                $tt->created_at?->toIso8601String(),

            'don_hang' => $don ? [
                'id' => $don->id,

                'ma_don' => $don->ma_don,

                'tong_tien' => $don->tong_tien,

                'trang_thai' => $don->trang_thai,

                'phuong_thuc_thanh_toan' =>
                    $don->phuong_thuc_thanh_toan,

                'trang_thai_thanh_toan' =>
                    $don->trang_thai_thanh_toan,

                'khach_hang' => [
                    'ho_ten' =>
                        $don->nguoiDung?->ho_ten,

                    'email' =>
                        $don->nguoiDung?->email,

                    'so_dien_thoai' =>
                        $don->nguoiDung?->so_dien_thoai
                ]
            ] : null,

            'khop_so_tien' => $don
                ? (int) $tt->so_tien === (int) $don->tong_tien
                : false
        ];
    }

    // 2. Danh sach giao dich va bo loc
    public function danhSach(array $boLoc = []): array
    {
        $query = ThanhToan::query()->with([
            'donHang.nguoiDung:id,ho_ten,email,so_dien_thoai'
        ]);

        // Tim kiem ma giao dich hoac ma don hang
        $tuKhoa = trim($boLoc['tu_khoa'] ?? '');

        if ($tuKhoa !== '') {
            $pattern = '%' . addcslashes(
                $tuKhoa,
                '\\%_'
            ) . '%';

            $query->where(function ($q) use ($pattern) {
                $q->where(
                    'ma_yeu_cau',
                    'like',
                    $pattern
                )->orWhere(
                    'ma_giao_dich_momo',
                    'like',
                    $pattern
                )->orWhere(
                    'ma_don_momo',
                    'like',
                    $pattern
                )->orWhereHas(
                    'donHang',
                    function ($sub) use ($pattern) {
                        $sub->where(
                            'ma_don',
                            'like',
                            $pattern
                        );
                    }
                );
            });
        }

        // Loc phuong thuc thanh toan
        if (!empty($boLoc['cong_thanh_toan'])) {
            $query->where(
                'cong_thanh_toan',
                $boLoc['cong_thanh_toan']
            );
        }

        // Loc trang thai giao dich
        if (!empty($boLoc['trang_thai'])) {
            $query->where(
                'trang_thai',
                $boLoc['trang_thai']
            );
        }

        // Loc ngay giao dich theo gio Viet Nam
        if (!empty($boLoc['ngay_giao_dich'])) {
            $batDau = Carbon::parse(
                $boLoc['ngay_giao_dich'],
                'Asia/Ho_Chi_Minh'
            )->startOfDay();

            $ketThuc = $batDau->copy()->addDay();

            $muiGioLuu = config('app.timezone', 'UTC');

            $tu = $batDau
                ->setTimezone($muiGioLuu)
                ->format('Y-m-d H:i:s');

            $den = $ketThuc
                ->setTimezone($muiGioLuu)
                ->format('Y-m-d H:i:s');

            $query->where(function ($q) use ($tu, $den) {
                $q->where(function ($sub) use ($tu, $den) {
                    $sub->where(
                        'thoi_gian_thanh_toan',
                        '>=',
                        $tu
                    )->where(
                        'thoi_gian_thanh_toan',
                        '<',
                        $den
                    );
                })->orWhere(function ($sub) use ($tu, $den) {
                    $sub->whereNull(
                        'thoi_gian_thanh_toan'
                    )->where(
                        'created_at',
                        '>=',
                        $tu
                    )->where(
                        'created_at',
                        '<',
                        $den
                    );
                });
            });
        }

        $moiTrang = max(
            1,
            min(100, (int) ($boLoc['moi_trang'] ?? 10))
        );

        return $query
            ->orderByDesc('id')
            ->paginate($moiTrang)
            ->through(fn ($tt) => $this->duLieu($tt))
            ->toArray();
    }

    // 3. Thong ke thanh toan
    public function thongKe(): array
    {
        $thongKe = ThanhToan::selectRaw(
            'trang_thai, COUNT(*) as so_luong'
        )
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai');

        $thanhCong = ThanhToan::where(
            'trang_thai',
            'thanh_cong'
        );

        $tongTien = (int) (clone $thanhCong)
            ->sum('so_tien');

        $tienMat = (int) (clone $thanhCong)
            ->where('cong_thanh_toan', 'tien_mat')
            ->sum('so_tien');

        $momo = (int) (clone $thanhCong)
            ->where('cong_thanh_toan', 'momo')
            ->sum('so_tien');

        $donChuaThanhToan = DonHang::where(
            'trang_thai_thanh_toan',
            'chua_thanh_toan'
        )
            ->where('trang_thai', '<>', 'da_huy')
            ->count();

        $donDaThanhToan = DonHang::where(
            'trang_thai_thanh_toan',
            'da_thanh_toan'
        )->count();

        return [
            'tong_giao_dich' =>
                (int) $thongKe->sum(),

            'thanh_cong' =>
                (int) ($thongKe['thanh_cong'] ?? 0),

            'cho_thanh_toan' =>
                (int) ($thongKe['cho_thanh_toan'] ?? 0),

            'don_chua_thanh_toan' =>
                $donChuaThanhToan,

            'don_da_thanh_toan' =>
                $donDaThanhToan,

            'tong_tien_da_thu' => $tongTien,

            'tong_tien_mat' => $tienMat,

            'tong_tien_momo' => $momo
        ];
    }

    // 4. Chi tiet giao dich
    public function chiTiet(int $id): array
    {
        $tt = ThanhToan::query()
            ->with([
                'donHang.nguoiDung:id,ho_ten,email,so_dien_thoai',
                'donHang.suatNhan'
            ])
            ->find($id);

        if (!$tt) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,

                    'message' =>
                        'Không tìm thấy giao dịch thanh toán.',

                    'errors' => (object) []
                ], 404)
            );
        }

        $ketQua = $this->duLieu($tt);

        $don = $tt->donHang;

        // Thong tin doi chieu
        $soGiaoDichThanhCong = ThanhToan::where(
            'don_hang_id',
            $tt->don_hang_id
        )->where(
            'trang_thai',
            'thanh_cong'
        )->count();

        $khopSoTien = $don
            && (int) $tt->so_tien === (int) $don->tong_tien;

        $khopPhuongThuc = $don
            && $tt->cong_thanh_toan
                === $don->phuong_thuc_thanh_toan;

        $daThanhToan = $don
            && $don->trang_thai_thanh_toan
                === 'da_thanh_toan';

        $ketQua['doi_chieu'] = [
            'khop_so_tien' => $khopSoTien,

            'khop_phuong_thuc' => $khopPhuongThuc,

            'don_da_thanh_toan' => $daThanhToan,

            'so_giao_dich_thanh_cong' =>
                $soGiaoDichThanhCong,

            'hop_le' =>
                $tt->trang_thai === 'thanh_cong'
                && $khopSoTien
                && $khopPhuongThuc
                && $daThanhToan
                && $soGiaoDichThanhCong === 1
        ];

        $ketQua['suat_nhan'] = $don?->suatNhan
            ? [
                'ngay_nhan' =>
                    $don->suatNhan->ngay_nhan
                        ->format('Y-m-d'),

                'gio_bat_dau' =>
                    $don->suatNhan->gio_bat_dau,

                'gio_ket_thuc' =>
                    $don->suatNhan->gio_ket_thuc
            ]
            : null;

        return $ketQua;
    }
}