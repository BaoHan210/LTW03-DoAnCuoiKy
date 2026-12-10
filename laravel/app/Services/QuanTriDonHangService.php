<?php

namespace App\Services;

use App\Models\DonHang;
use Illuminate\Http\Exceptions\HttpResponseException;

class QuanTriDonHangService
{
    // 1. Chuan hoa thong tin don hang
    private function duLieu(DonHang $don): array
    {
        $suat = $don->suatNhan;

        return [
            'id' => $don->id,

            'ma_don' => $don->ma_don,

            'nguoi_dung_id' => $don->nguoi_dung_id,

            'khach_hang' => [
                'ho_ten' => $don->nguoiDung?->ho_ten,
                'email' => $don->nguoiDung?->email,
                'so_dien_thoai' =>
                    $don->nguoiDung?->so_dien_thoai
            ],

            'suat_nhan' => $suat ? [
                'id' => $suat->id,

                'ngay_nhan' =>
                    $suat->ngay_nhan->format('Y-m-d'),

                'gio_bat_dau' => $suat->gio_bat_dau,

                'gio_ket_thuc' => $suat->gio_ket_thuc
            ] : null,

            'hinh_thuc_nhan' => $don->hinh_thuc_nhan,

            'vi_tri_giao' => $don->vi_tri_giao,

            'ghi_chu' => $don->ghi_chu,

            'tong_tien' => $don->tong_tien,

            'phuong_thuc_thanh_toan' =>
                $don->phuong_thuc_thanh_toan,

            'trang_thai_thanh_toan' =>
                $don->trang_thai_thanh_toan,

            'trang_thai' => $don->trang_thai,

            'ngay_dat' =>
                $don->created_at?->toIso8601String(),

            'updated_at' =>
                $don->updated_at?->toIso8601String()
        ];
    }

    // 2. Danh sach don hang
    public function danhSach(array $boLoc = []): array
    {
        $query = DonHang::query()->with([
            'nguoiDung:id,ho_ten,email,so_dien_thoai',
            'suatNhan'
        ]);

        // Tim kiem theo ma don hoac ten khach hang
        $tuKhoa = trim($boLoc['tu_khoa'] ?? '');

        if ($tuKhoa !== '') {
            $pattern = '%' . addcslashes(
                $tuKhoa,
                '\\%_'
            ) . '%';

            $query->where(function ($q) use ($pattern) {
                $q->where('ma_don', 'like', $pattern)
                    ->orWhereHas(
                        'nguoiDung',
                        function ($sub) use ($pattern) {
                            $sub->where(
                                'ho_ten',
                                'like',
                                $pattern
                            );
                        }
                    );
            });
        }

        // Loc trang thai don hang
        if (!empty($boLoc['trang_thai'])) {
            $query->where(
                'trang_thai',
                $boLoc['trang_thai']
            );
        }

        // Loc trang thai thanh toan
        if (!empty($boLoc['trang_thai_thanh_toan'])) {
            $query->where(
                'trang_thai_thanh_toan',
                $boLoc['trang_thai_thanh_toan']
            );
        }

        // Loc hinh thuc nhan mon
        if (!empty($boLoc['hinh_thuc_nhan'])) {
            $query->where(
                'hinh_thuc_nhan',
                $boLoc['hinh_thuc_nhan']
            );
        }

        // Loc ngay tao don theo mui gio Viet Nam
        if (!empty($boLoc['ngay_dat'])) {
            $batDau = \Illuminate\Support\Carbon::parse(
                $boLoc['ngay_dat'],
                'Asia/Ho_Chi_Minh'
            )->startOfDay();

            $ketThuc = $batDau->copy()->addDay();

            $muiGioLuu = config('app.timezone', 'UTC');

            $query->where(
                'created_at',
                '>=',
                $batDau->setTimezone($muiGioLuu)
                    ->format('Y-m-d H:i:s')
            )->where(
                'created_at',
                '<',
                $ketThuc->setTimezone($muiGioLuu)
                    ->format('Y-m-d H:i:s')
            );
        }

        // Gioi han phan trang
        $moiTrang = max(
            1,
            min(100, (int) ($boLoc['moi_trang'] ?? 10))
        );

        return $query
            ->orderByDesc('id')
            ->paginate($moiTrang)
            ->through(fn ($don) => $this->duLieu($don))
            ->toArray();
    }

    // 3. Thong ke don hang
    public function thongKe(): array
    {
        $thongKe = DonHang::selectRaw(
            'trang_thai, COUNT(*) as so_luong'
        )
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai');

        $moi = (int) ($thongKe['moi'] ?? 0);

        $dangLam = (int) ($thongKe['dang_lam'] ?? 0);

        $sanSang = (int) ($thongKe['san_sang'] ?? 0);

        $daNhan = (int) ($thongKe['da_nhan'] ?? 0);

        $daHuy = (int) ($thongKe['da_huy'] ?? 0);

        return [
            'tong_don_hang' => (int) $thongKe->sum(),

            'moi' => $moi,

            'dang_lam' => $dangLam,

            'san_sang' => $sanSang,

            'dang_thuc_hien' => $dangLam + $sanSang,

            'da_nhan' => $daNhan,

            'da_huy' => $daHuy
        ];
    }

    // 4. Chi tiet don hang
    public function chiTiet(int $id): array
    {
        $don = DonHang::query()
            ->with([
                'nguoiDung:id,ho_ten,email,so_dien_thoai',

                'suatNhan',

                'chiTietDon.chiTietTuyChon',

                'lichSuTrangThai.nguoiDung:id,ho_ten',

                'thanhToan'
            ])
            ->find($id);

        if (!$don) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đơn hàng.',
                    'errors' => (object) []
                ], 404)
            );
        }

        $ketQua = $this->duLieu($don);

        // Mon an va tuy chon tai thoi diem dat
        $ketQua['mon_an'] = $don->chiTietDon
            ->map(function ($mon) {
                return [
                    'id' => $mon->id,

                    'ten_mon' => $mon->ten_mon,

                    'so_luong' => $mon->so_luong,

                    'gia_mon' => $mon->gia_mon,

                    'gia_tuy_chon' => $mon->gia_tuy_chon,

                    'don_gia' => $mon->don_gia,

                    'thanh_tien' => $mon->thanh_tien,

                    'ghi_chu' => $mon->ghi_chu,

                    'tuy_chon' => $mon->chiTietTuyChon
                        ->map(fn ($tc) => [
                            'ten_tuy_chon' =>
                                $tc->ten_tuy_chon,

                            'gia_cong_them' =>
                                $tc->gia_cong_them
                        ])
                        ->values()
                        ->all()
                ];
            })
            ->values()
            ->all();

        // Lich su trang thai don hang
        $ketQua['lich_su'] = $don->lichSuTrangThai
            ->sortBy('id')
            ->map(fn ($ls) => [
                'id' => $ls->id,

                'nguoi_thuc_hien' =>
                    $ls->nguoiDung?->ho_ten,

                'trang_thai_cu' =>
                    $ls->trang_thai_cu,

                'trang_thai_moi' =>
                    $ls->trang_thai_moi,

                'ghi_chu' => $ls->ghi_chu,

                'thoi_gian' =>
                    $ls->created_at?->toIso8601String()
            ])
            ->values()
            ->all();

        // Thong tin giao dich thanh toan
        $ketQua['giao_dich'] = $don->thanhToan
            ->sortByDesc('id')
            ->map(fn ($tt) => [
                'id' => $tt->id,

                'cong_thanh_toan' =>
                    $tt->cong_thanh_toan,

                'ma_yeu_cau' => $tt->ma_yeu_cau,

                'so_tien' => $tt->so_tien,

                'trang_thai' => $tt->trang_thai,

                'thoi_gian_thanh_toan' =>
                    $tt->thoi_gian_thanh_toan
                        ?->toIso8601String()
            ])
            ->values()
            ->all();

        return $ketQua;
    }
}