<?php

namespace App\Services;

use App\Models\DanhMuc;
use App\Models\Mon;

class ThucDonService
{
    public function danhMuc(): array
    {
        return DanhMuc::where('hoat_dong', true)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get()
            ->toArray();
    }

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

    public function chiTiet(int $id): ?array
    {
        $mon = Mon::with([
            'danhMuc',
            'nhomTuyChon' => function ($query) {
                $query->where('nhom_tuy_chon.hoat_dong', true)
                    ->orderBy('mon_nhom_tuy_chon.thu_tu');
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
                        (int) $nhom->pivot->so_luong_toi_thieu,

                    'so_luong_toi_da' =>
                        (int) $nhom->pivot->so_luong_toi_da,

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