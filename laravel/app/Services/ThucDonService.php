<?php

namespace App\Services;

use App\Models\DanhMuc;
use App\Models\Mon;

class ThucDonService
{
    // =========================================
    // 1. DANH SACH DANH MUC
    // =========================================

    public function danhMuc(): array
    {
        return DanhMuc::where('hoat_dong', true)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    // =========================================
    // 2. DANH SACH MON AN
    // Giu nguyen API cu cua C5
    // =========================================

    public function danhSachMon(): array
    {
        return Mon::with('danhMuc')
            ->whereHas('danhMuc', function ($query) {
                $query->where('hoat_dong', true);
            })
            ->where('tinh_trang', 'dang_kinh_doanh')
            ->orderBy('id')
            ->get()
            ->map(fn ($mon) => $this->duLieuMon($mon))
            ->all();
    }

    // =========================================
    // 3. C6 BO SUNG
    // TIM KIEM, LOC, SAP XEP VA PHAN TRANG
    // =========================================

    public function timKiem(array $boLoc): array
    {
        $query = Mon::with('danhMuc')
            ->whereHas('danhMuc', function ($q) {
                $q->where('hoat_dong', true);
            })
            ->where(
                'tinh_trang',
                'dang_kinh_doanh'
            );


        // 3.1. Tim kiem theo tu khoa
        $tuKhoa = trim(
            $boLoc['tu_khoa'] ?? ''
        );

        if ($tuKhoa !== '') {

            // Chuan hoa ky tu d tieng Viet
            $tuKhoa = str_replace(
                ['đ', 'Đ'],
                ['d', 'D'],
                $tuKhoa
            );

            // Xu ly ky tu dac biet trong LIKE
            $tuKhoaAnToan = str_replace(
                ['!', '%', '_'],
                ['!!', '!%', '!_'],
                $tuKhoa
            );

            $mauTimKiem = '%' . $tuKhoaAnToan . '%';

            $query->where(function ($q) use (
                $mauTimKiem
            ) {
                $q->whereRaw(
                    "REPLACE(REPLACE(ten, 'đ', 'd'), 'Đ', 'D')
                    COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!'",
                    [$mauTimKiem]
                )
                ->orWhereRaw(
                    "REPLACE(REPLACE(ma_mon, 'đ', 'd'), 'Đ', 'D')
                    COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!'",
                    [$mauTimKiem]
                )
                ->orWhereRaw(
                    "REPLACE(REPLACE(mo_ta, 'đ', 'd'), 'Đ', 'D')
                    COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!'",
                    [$mauTimKiem]
                );
            });
        }

        // 3.2. Loc theo danh muc
        if (!empty($boLoc['danh_muc_id'])) {
            $query->where(
                'danh_muc_id',
                $boLoc['danh_muc_id']
            );
        }

        // 3.3. Loc theo khoang gia
        if (isset($boLoc['gia_min'])) {
            $query->where(
                'gia',
                '>=',
                $boLoc['gia_min']
            );
        }

        if (isset($boLoc['gia_max'])) {
            $query->where(
                'gia',
                '<=',
                $boLoc['gia_max']
            );
        }

        // 3.4. Sap xep theo danh sach cho phep
        switch ($boLoc['sap_xep'] ?? 'mac_dinh') {

            case 'gia_tang':
                $query->orderBy('gia', 'asc');
                break;

            case 'gia_giam':
                $query->orderBy('gia', 'desc');
                break;

            case 'ten_az':
                $query->orderBy('ten', 'asc');
                break;

            case 'moi_nhat':
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Bao dam thu tu on dinh khi phan trang
        $query->orderBy('id', 'asc');

        // 3.5. Phan trang
        $soDong = (int) (
            $boLoc['so_dong'] ?? 10
        );

        $soDong = max(1, min(50, $soDong));

        $trang = max(
            1,
            (int) ($boLoc['trang'] ?? 1)
        );

        $tongSo = $query->count();

        $tongTrang = max(
            1,
            (int) ceil($tongSo / $soDong)
        );

        $trang = min($trang, $tongTrang);

        $ketQua = $query->paginate(
            $soDong,
            ['*'],
            'trang',
            $trang,
            $tongSo
        );

        return [
            'danh_sach' => $ketQua
                ->getCollection()
                ->map(fn ($mon) => $this->duLieuMon($mon))
                ->values()
                ->all(),

            'tong_so' => $ketQua->total(),

            'trang_hien_tai' =>
                $ketQua->currentPage(),

            'tong_trang' =>
                $ketQua->lastPage(),

            'so_dong' =>
                $ketQua->perPage()
        ];
    }

    // =========================================
    // 4. CHI TIET MON AN
    // Giu nguyen chuc nang cua C5
    // =========================================

    public function chiTiet(int $id): ?array
    {
        $mon = Mon::with([
            'danhMuc',

            'nhomTuyChon' => function ($query) {
                $query->where(
                    'nhom_tuy_chon.hoat_dong',
                    true
                )->orderBy(
                    'mon_nhom_tuy_chon.thu_tu'
                );
            },

            'nhomTuyChon.tuyChon' => function ($query) {
                $query->where('hoat_dong', true)
                    ->orderBy('thu_tu');
            }

        ])->whereHas('danhMuc', function ($query) {
            $query->where('hoat_dong', true);

        })->where('tinh_trang', 'dang_kinh_doanh')
            ->find($id);

        if (!$mon) {
            return null;
        }

        $duLieu = $this->duLieuMon($mon);

        $duLieu['nhom_tuy_chon'] = $mon->nhomTuyChon
            ->map(function ($nhom) {

                return [
                    'id' => $nhom->id,

                    'ten' => $nhom->ten,

                    'bat_buoc' =>
                        (bool) $nhom->pivot->bat_buoc,

                    'so_luong_toi_thieu' =>
                        (int) $nhom->pivot
                            ->so_luong_toi_thieu,

                    'so_luong_toi_da' =>
                        (int) $nhom->pivot
                            ->so_luong_toi_da,

                    'lua_chon' => $nhom->tuyChon
                        ->map(function ($tuyChon) {

                            return [
                                'id' => $tuyChon->id,

                                'ten' => $tuyChon->ten,

                                'gia_cong_them' =>
                                    $tuyChon->gia_them
                            ];

                        })->values()->all()
                ];

            })->values()->all();

        return $duLieu;
    }

    // =========================================
    // 5. CHUAN HOA DU LIEU MON AN
    // =========================================

    private function duLieuMon(Mon $mon): array
    {
        return [
            'id' => $mon->id,

            'ma_mon' => $mon->ma_mon,

            'ten' => $mon->ten,

            'danh_muc' => $mon->danhMuc?->ten,

            'danh_muc_id' => $mon->danh_muc_id,

            'mo_ta' => $mon->mo_ta,

            'gia' => $mon->gia,

            'hinh_anh' => $mon->hinh_anh,

            'tinh_trang' => $mon->tinh_trang
        ];
    }
}
