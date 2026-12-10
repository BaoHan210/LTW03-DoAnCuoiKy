<?php

namespace App\Services;

use App\Models\DanhMuc;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class DanhMucService
{
    // 1. Lay danh sach danh muc
    public function danhSach(array $boLoc = []): array
    {
        $query = DanhMuc::withCount('mon');


        // Tim kiem theo ten hoac mo ta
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

        // Loc trang thai
        if (isset($boLoc['hoat_dong'])) {
            $query->where(
                'hoat_dong',
                (bool) $boLoc['hoat_dong']
            );
        }

        // Sap xep theo danh sach cot cho phep
        $cotChoPhep = [
            'id',
            'ten',
            'thu_tu',
            'created_at',
            'mon_count'
        ];

        $sapXep = $boLoc['sap_xep'] ?? 'thu_tu';

        if (!in_array($sapXep, $cotChoPhep, true)) {
            $sapXep = 'thu_tu';
        }

        $huong = ($boLoc['huong'] ?? 'asc') === 'desc'
            ? 'desc'
            : 'asc';

        $query->orderBy($sapXep, $huong);

        if ($sapXep !== 'id') {
            $query->orderBy('id', 'asc');
        }

        // Phan trang
        $moiTrang = max(
            1,
            min(100, (int) ($boLoc['moi_trang'] ?? 10))
        );

        return $query->paginate($moiTrang)->toArray();
    }

    // 2. Tim danh muc theo ID
    private function timDanhMuc(
        int $id,
        bool $khoa = false
    ): DanhMuc
    {
        $query = DanhMuc::whereKey($id);

        if ($khoa) {
            $query->lockForUpdate();
        }

        $danhMuc = $query->first();

        if (!$danhMuc) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy danh mục.',
                    'errors' => (object) []
                ], 404)
            );
        }

        return $danhMuc;
    }

    // 3. Xem chi tiet danh muc
    public function chiTiet(int $id): array
    {
        return $this->timDanhMuc($id)
            ->loadCount('mon')
            ->toArray();
    }

    // 4. Them danh muc
    public function them(array $duLieu): array
    {
        try {
            $danhMuc = DanhMuc::create($duLieu);

            return $danhMuc
                ->loadCount('mon')
                ->toArray();

        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages([
                'ten' => [
                    'Tên danh mục đã tồn tại.'
                ]
            ]);
        }
    }

    // 5. Cap nhat danh muc
    public function capNhat(
        int $id,
        array $duLieu
    ): array
    {
        $danhMuc = $this->timDanhMuc($id);

        try {
            $danhMuc->update($duLieu);

            return $danhMuc
                ->refresh()
                ->loadCount('mon')
                ->toArray();

        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages([
                'ten' => [
                    'Tên danh mục đã tồn tại.'
                ]
            ]);
        }
    }

    // 6. Xoa danh muc
    public function xoa(int $id): void
    {
        try {
            DB::transaction(function () use ($id) {

                $danhMuc = $this->timDanhMuc($id, true);

                if ($danhMuc->mon()->exists()) {
                    throw ValidationException::withMessages([
                        'danh_muc' => [
                            'Không thể xóa danh mục đang chứa món ăn.'
                        ]
                    ]);
                }

                $danhMuc->delete();
            }, 3);

        } catch (QueryException $e) {

            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                throw ValidationException::withMessages([
                    'danh_muc' => [
                        'Danh mục đang được dữ liệu khác tham chiếu.'
                    ]
                ]);
            }

            throw $e;
        }
    }
}
