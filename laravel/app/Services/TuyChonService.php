<?php

namespace App\Services;

use App\Models\NhomTuyChon;
use App\Models\TuyChon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class TuyChonService
{
    // =========================================
    // 1. HAM HO TRO
    // =========================================

    private function khongHopLe(
        string $truong,
        string $message
    ): never
    {
        throw ValidationException::withMessages([
            $truong => [$message]
        ]);
    }

    private function khongTimThay(
        string $message
    ): never
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => $message,
                'errors' => (object) []
            ], 404)
        );
    }

    private function timNhom(
        int $id,
        bool $khoa = false
    ): NhomTuyChon
    {
        $query = NhomTuyChon::whereKey($id);

        if ($khoa) {
            $query->lockForUpdate();
        }

        $nhom = $query->first();

        if (!$nhom) {
            $this->khongTimThay(
                'Không tìm thấy nhóm tùy chọn.'
            );
        }

        return $nhom;
    }

    private function timTuyChon(
        int $id,
        bool $khoa = false
    ): TuyChon
    {
        $query = TuyChon::whereKey($id);

        if ($khoa) {
            $query->lockForUpdate();
        }

        $tuyChon = $query->first();

        if (!$tuyChon) {
            $this->khongTimThay(
                'Không tìm thấy lựa chọn.'
            );
        }

        return $tuyChon;
    }

    private function phanTrang(
        $query,
        array $boLoc,
        array $cotChoPhep,
        string $macDinh = 'id'
    ): array
    {
        $sapXep = $boLoc['sap_xep'] ?? $macDinh;

        if (!in_array($sapXep, $cotChoPhep, true)) {
            $sapXep = $macDinh;
        }

        $huong = ($boLoc['huong'] ?? 'asc') === 'desc'
            ? 'desc'
            : 'asc';

        $query->orderBy($sapXep, $huong);

        if ($sapXep !== 'id') {
            $query->orderBy('id');
        }

        $moiTrang = max(
            1,
            min(100, (int) ($boLoc['moi_trang'] ?? 10))
        );

        return $query->paginate($moiTrang)
            ->toArray();
    }

    // =========================================
    // 2. DANH SACH NHOM TUY CHON
    // =========================================

    public function danhSachNhom(
        array $boLoc = []
    ): array
    {
        $query = NhomTuyChon::withCount([
            'mon',
            'tuyChon',
            'tuyChon as tuy_chon_hoat_dong_count'
                => function ($q) {
                    $q->where('hoat_dong', true);
                }
        ]);

        $tuKhoa = trim($boLoc['tu_khoa'] ?? '');

        if ($tuKhoa !== '') {
            $query->where(function ($q) use ($tuKhoa) {
                $q->where(
                    'ten',
                    'like',
                    '%' . $tuKhoa . '%'
                )->orWhere(
                    'mo_ta',
                    'like',
                    '%' . $tuKhoa . '%'
                );
            });
        }

        if (isset($boLoc['hoat_dong'])) {
            $query->where(
                'hoat_dong',
                (bool) $boLoc['hoat_dong']
            );
        }

        return $this->phanTrang(
            $query,
            $boLoc,
            [
                'id',
                'ten',
                'created_at',
                'mon_count',
                'tuy_chon_count'
            ]
        );
    }

    // =========================================
    // 3. DU LIEU NHOM CHO BIEU MAU
    // =========================================

    public function duLieuBieuMau(): array
    {
        return NhomTuyChon::orderBy('ten')
            ->orderBy('id')
            ->get([
                'id',
                'ten',
                'hoat_dong'
            ])->toArray();
    }

    // =========================================
    // 4. XEM CHI TIET NHOM
    // =========================================

    public function chiTietNhom(int $id): array
    {
        return $this->timNhom($id)
            ->load([
                'tuyChon' => function ($query) {
                    $query->orderBy('thu_tu')
                        ->orderBy('id');
                },
                'mon'
            ])
            ->loadCount([
                'mon',
                'tuyChon'
            ])
            ->toArray();
    }

    // =========================================
    // 5. THEM NHOM
    // =========================================

    public function themNhom(array $duLieu): array
    {
        return NhomTuyChon::create([
            'ten' => $duLieu['ten'],
            'mo_ta' => $duLieu['mo_ta'] ?? null,
            'hoat_dong' => $duLieu['hoat_dong']
        ])->toArray();
    }

    // =========================================
    // 6. CAP NHAT NHOM
    // =========================================

    public function capNhatNhom(
        int $id,
        array $duLieu
    ): array
    {
        return DB::transaction(function () use (
            $id,
            $duLieu
        ) {
            $nhom = $this->timNhom($id, true);

            // Bao ve cac mon dang kinh doanh

            if (!(bool) $duLieu['hoat_dong']) {

                $dangSuDung = $nhom->mon()
                    ->where(
                        'mon.tinh_trang',
                        'dang_kinh_doanh'
                    )
                    ->exists();

                if ($dangSuDung) {
                    $this->khongHopLe(
                        'hoat_dong',
                        'Không thể ngừng hoạt động nhóm đang '
                        . 'được món kinh doanh sử dụng. '
                        . 'Hãy gỡ liên kết hoặc ngừng kinh doanh món trước.'
                    );
                }
            }

            $nhom->update([
                'ten' => $duLieu['ten'],
                'mo_ta' => $duLieu['mo_ta'] ?? null,
                'hoat_dong' => $duLieu['hoat_dong']
            ]);

            return $nhom->refresh()->toArray();

        }, 3);
    }

    // =========================================
    // 7. XOA NHOM
    // =========================================

    public function xoaNhom(int $id): void
    {
        try {
            DB::transaction(function () use ($id) {

                $nhom = $this->timNhom($id, true);

                if ($nhom->mon()->exists()) {
                    $this->khongHopLe(
                        'nhom_tuy_chon',
                        'Không thể xóa nhóm đang liên kết với món ăn.'
                    );
                }

                if ($nhom->tuyChon()->exists()) {
                    $this->khongHopLe(
                        'nhom_tuy_chon',
                        'Không thể xóa nhóm đang chứa lựa chọn. '
                        . 'Hãy xử lý các lựa chọn trước.'
                    );
                }

                $nhom->delete();

            }, 3);

        } catch (QueryException $e) {

            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                $this->khongHopLe(
                    'nhom_tuy_chon',
                    'Nhóm đang được dữ liệu khác tham chiếu.'
                );
            }

            throw $e;
        }
    }

    // =========================================
    // 8. DANH SACH LUA CHON
    // =========================================

    public function danhSachTuyChon(
        array $boLoc = []
    ): array
    {
        $query = TuyChon::with('nhomTuyChon');

        $tuKhoa = trim($boLoc['tu_khoa'] ?? '');

        if ($tuKhoa !== '') {

            $query->where(function ($q) use ($tuKhoa) {

                $q->where(
                    'ten',
                    'like',
                    '%' . $tuKhoa . '%'
                )->orWhereHas(
                    'nhomTuyChon',
                    function ($nhom) use ($tuKhoa) {
                        $nhom->where(
                            'ten',
                            'like',
                            '%' . $tuKhoa . '%'
                        );
                    }
                );
            });
        }

        if (isset($boLoc['nhom_tuy_chon_id'])) {
            $query->where(
                'nhom_tuy_chon_id',
                $boLoc['nhom_tuy_chon_id']
            );
        }

        if (isset($boLoc['hoat_dong'])) {
            $query->where(
                'hoat_dong',
                (bool) $boLoc['hoat_dong']
            );
        }

        return $this->phanTrang(
            $query,
            $boLoc,
            [
                'id',
                'ten',
                'gia_them',
                'thu_tu',
                'created_at'
            ],
            'thu_tu'
        );
    }

    // =========================================
    // 9. CHI TIET LUA CHON
    // =========================================

    public function chiTietTuyChon(
        int $id
    ): array
    {
        return $this->timTuyChon($id)
            ->load('nhomTuyChon')
            ->toArray();
    }

    // =========================================
    // 10. KIEM TRA SO LUA CHON CON LAI
    // =========================================

    private function kiemTraSoLuaChonConLai(
        NhomTuyChon $nhom,
        int $idLoaiBo
    ): void
    {
        $soConLai = $nhom->tuyChon()
            ->where('hoat_dong', true)
            ->where('id', '<>', $idLoaiBo)
            ->count();

        $danhSachMon = $nhom->mon()
            ->where(
                'mon.tinh_trang',
                'dang_kinh_doanh'
            )
            ->get();

        foreach ($danhSachMon as $mon) {

            $toiThieu = max(
                (int) $mon->pivot->so_luong_toi_thieu,
                $mon->pivot->bat_buoc ? 1 : 0
            );

            if ($soConLai < $toiThieu) {
                $this->khongHopLe(
                    'tuy_chon',
                    'Không thể bỏ lựa chọn vì món '
                    . $mon->ten
                    . ' sẽ không còn đủ số lựa chọn bắt buộc.'
                );
            }
        }
    }

    // =========================================
    // 11. THEM LUA CHON
    // =========================================

    public function themTuyChon(
        array $duLieu
    ): array
    {
        try {
            return DB::transaction(function () use (
                $duLieu
            ) {
                $nhom = $this->timNhom(
                    (int) $duLieu['nhom_tuy_chon_id'],
                    true
                );

                $tuyChon = TuyChon::create([
                    'nhom_tuy_chon_id' => $nhom->id,
                    'ten' => $duLieu['ten'],
                    'gia_them' => $duLieu['gia_them'],
                    'hoat_dong' => $duLieu['hoat_dong'],
                    'thu_tu' => $duLieu['thu_tu']
                ]);

                return $tuyChon
                    ->load('nhomTuyChon')
                    ->toArray();

            }, 3);

        } catch (UniqueConstraintViolationException $e) {

            $this->khongHopLe(
                'ten',
                'Tên lựa chọn đã tồn tại trong nhóm này.'
            );
        }
    }

    // =========================================
    // 12. CAP NHAT LUA CHON
    // =========================================

    public function capNhatTuyChon(
        int $id,
        array $duLieu
    ): array
    {
        try {
            return DB::transaction(function () use (
                $id,
                $duLieu
            ) {
                $banDau = $this->timTuyChon($id);

                $nhom = $this->timNhom(
                    $banDau->nhom_tuy_chon_id,
                    true
                );

                $tuyChon = $this->timTuyChon(
                    $id,
                    true
                );

                // Khong chuyen lua chon sang nhom khac

                if (
                    (int) $duLieu['nhom_tuy_chon_id']
                    !== (int) $tuyChon->nhom_tuy_chon_id
                ) {
                    $this->khongHopLe(
                        'nhom_tuy_chon_id',
                        'Không thể chuyển lựa chọn sang nhóm khác. '
                        . 'Hãy tạo lựa chọn mới nếu cần.'
                    );
                }

                if (
                    $tuyChon->hoat_dong
                    && !(bool) $duLieu['hoat_dong']
                ) {
                    $this->kiemTraSoLuaChonConLai(
                        $nhom,
                        $id
                    );
                }

                $tuyChon->update([
                    'ten' => $duLieu['ten'],
                    'gia_them' => $duLieu['gia_them'],
                    'hoat_dong' => $duLieu['hoat_dong'],
                    'thu_tu' => $duLieu['thu_tu']
                ]);

                return $tuyChon->refresh()
                    ->load('nhomTuyChon')
                    ->toArray();

            }, 3);

        } catch (UniqueConstraintViolationException $e) {

            $this->khongHopLe(
                'ten',
                'Tên lựa chọn đã tồn tại trong nhóm này.'
            );
        }
    }

    // =========================================
    // 13. XOA LUA CHON
    // =========================================

    public function xoaTuyChon(int $id): void
    {
        try {
            DB::transaction(function () use ($id) {

                $banDau = $this->timTuyChon($id);

                $nhom = $this->timNhom(
                    $banDau->nhom_tuy_chon_id,
                    true
                );

                $tuyChon = $this->timTuyChon(
                    $id,
                    true
                );

                $daDuocDat = DB::table(
                    'chi_tiet_tuy_chon'
                )->where(
                    'tuy_chon_id',
                    $id
                )->exists();

                if ($daDuocDat) {
                    $this->khongHopLe(
                        'tuy_chon',
                        'Không thể xóa lựa chọn đã xuất hiện '
                        . 'trong đơn hàng. Hãy ngừng sử dụng.'
                    );
                }

                if ($tuyChon->hoat_dong) {
                    $this->kiemTraSoLuaChonConLai(
                        $nhom,
                        $id
                    );
                }

                $tuyChon->delete();

            }, 3);

        } catch (QueryException $e) {

            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                $this->khongHopLe(
                    'tuy_chon',
                    'Lựa chọn đang được dữ liệu khác tham chiếu.'
                );
            }

            throw $e;
        }
    }
}
