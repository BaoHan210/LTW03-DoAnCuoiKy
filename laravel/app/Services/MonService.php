<?php

namespace App\Services;

use App\Models\Mon;
use App\Models\DanhMuc;
use App\Models\NhomTuyChon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class MonService
{
    // =========================================
    // 1. DANH SACH MON AN
    // =========================================

    public function danhSach(array $boLoc = []): array
    {
        $query = Mon::with('danhMuc')
            ->withCount('nhomTuyChon');


        // Tim kiem theo ma, ten va mo ta
        $tuKhoa = trim($boLoc['tu_khoa'] ?? '');

        if ($tuKhoa !== '') {

            $tuKhoa = str_replace(
                ['đ', 'Đ'],
                ['d', 'D'],
                $tuKhoa
            );

            $mau = '%' . str_replace(
                ['!', '%', '_'],
                ['!!', '!%', '!_'],
                $tuKhoa
            ) . '%';

            $query->where(function ($q) use ($mau) {
                $q->whereRaw(
                    "REPLACE(REPLACE(ma_mon, 'đ', 'd'), 'Đ', 'D')
                    COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!'",
                    [$mau]
                )
                ->orWhereRaw(
                    "REPLACE(REPLACE(ten, 'đ', 'd'), 'Đ', 'D')
                    COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!'",
                    [$mau]
                )
                ->orWhereRaw(
                    "REPLACE(REPLACE(mo_ta, 'đ', 'd'), 'Đ', 'D')
                    COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!'",
                    [$mau]
                );
            });
        }

        // Loc danh muc

        if (isset($boLoc['danh_muc_id'])) {
            $query->where(
                'danh_muc_id',
                $boLoc['danh_muc_id']
            );
        }

        // Loc tinh trang

        if (isset($boLoc['tinh_trang'])) {
            $query->where(
                'tinh_trang',
                $boLoc['tinh_trang']
            );
        }

        // Loc khoang gia

        if (isset($boLoc['gia_tu'])) {
            $query->where(
                'gia',
                '>=',
                $boLoc['gia_tu']
            );
        }

        if (isset($boLoc['gia_den'])) {
            $query->where(
                'gia',
                '<=',
                $boLoc['gia_den']
            );
        }

        // Sap xep

        $cotChoPhep = [
            'id',
            'ma_mon',
            'ten',
            'gia',
            'created_at'
        ];

        $sapXep = $boLoc['sap_xep'] ?? 'id';

        if (!in_array($sapXep, $cotChoPhep, true)) {
            $sapXep = 'id';
        }

        $huong = ($boLoc['huong'] ?? 'asc') === 'desc'
            ? 'desc'
            : 'asc';

        $query->orderBy($sapXep, $huong);

        if ($sapXep !== 'id') {
            $query->orderBy('id');
        }

        // Phan trang

        $moiTrang = max(
            1,
            min(100, (int) ($boLoc['moi_trang'] ?? 10))
        );

        return $query->paginate($moiTrang)->toArray();
    }

    // =========================================
    // 2. DU LIEU CHO BIEU MAU
    // =========================================

    public function duLieuBieuMau(): array
    {
        return [
            'danh_muc' => DanhMuc::orderBy('thu_tu')
                ->orderBy('id')
                ->get([
                    'id',
                    'ten',
                    'hoat_dong'
                ])->toArray(),

            'nhom_tuy_chon' => NhomTuyChon::withCount([
                'tuyChon',
                'tuyChon as tuy_chon_hoat_dong_count'
                    => function ($query) {
                        $query->where('hoat_dong', true);
                    }
            ])->orderBy('ten')
                ->orderBy('id')
                ->get()
                ->toArray()
        ];
    }

    // =========================================
    // 3. TIM MON AN
    // =========================================

    private function timMon(
        int $id,
        bool $khoa = false
    ): Mon
    {
        $query = Mon::whereKey($id);

        if ($khoa) {
            $query->lockForUpdate();
        }

        $mon = $query->first();

        if (!$mon) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy món ăn.',
                    'errors' => (object) []
                ], 404)
            );
        }

        return $mon;
    }

    // =========================================
    // 4. XEM CHI TIET
    // =========================================

    public function chiTiet(int $id): array
    {
        return $this->timMon($id)
            ->load([
                'danhMuc',
                'nhomTuyChon.tuyChon'
            ])
            ->toArray();
    }

    // =========================================
    // 5. TACH THONG TIN MON AN
    // =========================================

    private function duLieuMon(array $duLieu): array
    {
        return [
            'ma_mon' => $duLieu['ma_mon'],
            'ten' => $duLieu['ten'],
            'danh_muc_id' => $duLieu['danh_muc_id'],
            'gia' => $duLieu['gia'],
            'mo_ta' => $duLieu['mo_ta'] ?? null,
            'tinh_trang' => $duLieu['tinh_trang']
        ];
    }

    // =========================================
    // 6. DONG BO NHOM TUY CHON
    // =========================================

    private function dongBoNhom(
        Mon $mon,
        array $danhSachNhom
    ): void
    {
        $lienKet = [];

        foreach ($danhSachNhom as $i => $nhom) {

            $nhomCSDL = NhomTuyChon::whereKey(
                $nhom['id']
            )->lockForUpdate()->first();

            if (!$nhomCSDL) {
                throw ValidationException::withMessages([
                    "nhom_tuy_chon.$i.id" => [
                        'Nhóm tùy chọn không tồn tại.'
                    ]
                ]);
            }

            $soLuaChon = $nhomCSDL->tuyChon()
                ->where('hoat_dong', true)
                ->count();

            $batBuoc = (bool) $nhom['bat_buoc'];

            $toiThieu = max(
                (int) $nhom['so_luong_toi_thieu'],
                $batBuoc ? 1 : 0
            );

            $toiDa = (int) $nhom['so_luong_toi_da'];

            if ($toiThieu > $toiDa) {
                throw ValidationException::withMessages([
                    "nhom_tuy_chon.$i" => [
                        'Giới hạn số lượng tùy chọn không hợp lệ.'
                    ]
                ]);
            }

            if (
                $mon->tinh_trang === 'dang_kinh_doanh'
                && (
                    !$nhomCSDL->hoat_dong
                    || $toiThieu > $soLuaChon
                )
            ) {
                throw ValidationException::withMessages([
                    "nhom_tuy_chon.$i" => [
                        'Nhóm tùy chọn '
                        . $nhomCSDL->ten
                        . ' đang ngừng hoạt động hoặc không đủ lựa chọn.'
                    ]
                ]);
            }

            $lienKet[$nhomCSDL->id] = [
                'bat_buoc' => $batBuoc,
                'so_luong_toi_thieu' => $toiThieu,
                'so_luong_toi_da' => $toiDa,
                'thu_tu' => (int) $nhom['thu_tu']
            ];
        }

        $mon->nhomTuyChon()->sync($lienKet);
    }

    // =========================================
    // 7. THEM MON AN
    // =========================================

    public function them(array $duLieu): array
    {
        try {
            return DB::transaction(function () use (
                $duLieu
            ) {
                $mon = Mon::create(
                    $this->duLieuMon($duLieu)
                );

                $this->dongBoNhom(
                    $mon,
                    $duLieu['nhom_tuy_chon']
                );

                return $mon->load([
                    'danhMuc',
                    'nhomTuyChon.tuyChon'
                ])->toArray();

            }, 3);

        } catch (UniqueConstraintViolationException $e) {

            throw ValidationException::withMessages([
                'ma_mon' => [
                    'Mã món ăn đã tồn tại.'
                ]
            ]);
        }
    }

    // =========================================
    // 8. CAP NHAT MON AN
    // =========================================

    public function capNhat(
        int $id,
        array $duLieu
    ): array
    {
        try {
            return DB::transaction(function () use (
                $id,
                $duLieu
            ) {
                $mon = $this->timMon($id, true);

                $mon->update(
                    $this->duLieuMon($duLieu)
                );

                $this->dongBoNhom(
                    $mon,
                    $duLieu['nhom_tuy_chon']
                );

                return $mon->refresh()->load([
                    'danhMuc',
                    'nhomTuyChon.tuyChon'
                ])->toArray();

            }, 3);

        } catch (UniqueConstraintViolationException $e) {

            throw ValidationException::withMessages([
                'ma_mon' => [
                    'Mã món ăn đã tồn tại.'
                ]
            ]);
        }
    }

    // =========================================
    // 9. XOA MON AN
    // =========================================

    public function xoa(int $id): void
    {
        try {
            DB::transaction(function () use ($id) {

                $mon = $this->timMon($id, true);

                $daDuocDat = DB::table('chi_tiet_don')
                    ->where('mon_id', $mon->id)
                    ->exists();

                if ($daDuocDat) {
                    throw ValidationException::withMessages([
                        'mon' => [
                            'Không thể xóa món đã xuất hiện trong đơn hàng. '
                            . 'Hãy chuyển món sang ngừng kinh doanh.'
                        ]
                    ]);
                }

                // Lien ket mon - nhom duoc xoa cung mon

                $mon->nhomTuyChon()->detach();

                $mon->delete();

            }, 3);

        } catch (QueryException $e) {

            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                throw ValidationException::withMessages([
                    'mon' => [
                        'Món ăn đang được dữ liệu khác tham chiếu.'
                    ]
                ]);
            }

            throw $e;
        }
    }
}
