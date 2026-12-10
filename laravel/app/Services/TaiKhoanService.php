<?php

namespace App\Services;

use App\Models\NguoiDung;
use App\Models\VaiTro;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class TaiKhoanService
{
    // 1. Chuan hoa du lieu tra ve
    private function duLieu(NguoiDung $taiKhoan): array
    {
        return [
            'id' => $taiKhoan->id,
            'ho_ten' => $taiKhoan->ho_ten,
            'email' => $taiKhoan->email,
            'so_dien_thoai' => $taiKhoan->so_dien_thoai,
            'vai_tro_id' => $taiKhoan->vai_tro_id,
            'vai_tro' => $taiKhoan->vaiTro?->ma_vai_tro,
            'ten_vai_tro' => $taiKhoan->vaiTro?->ten_vai_tro,
            'trang_thai' => $taiKhoan->trang_thai,
            'created_at' => $taiKhoan->created_at,
            'updated_at' => $taiKhoan->updated_at
        ];
    }

    // 2. Tim tai khoan theo ID
    private function timTaiKhoan(int $id): NguoiDung
    {
        $taiKhoan = NguoiDung::with('vaiTro')->find($id);

        if (!$taiKhoan) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy tài khoản.',
                    'errors' => (object) []
                ], 404)
            );
        }

        return $taiKhoan;
    }

    // 3. Danh sach, tim kiem, loc va phan trang
    public function danhSach(array $boLoc = []): array
    {
        $query = NguoiDung::with('vaiTro');

        $tuKhoa = trim($boLoc['tu_khoa'] ?? '');

        if ($tuKhoa !== '') {
            $query->where(function ($q) use ($tuKhoa) {
                $q->where('ho_ten', 'like', '%' . $tuKhoa . '%')
                    ->orWhere('email', 'like', '%' . $tuKhoa . '%');
            });
        }

        if (!empty($boLoc['vai_tro'])) {
            $query->whereHas('vaiTro', function ($q) use ($boLoc) {
                $q->where('ma_vai_tro', $boLoc['vai_tro']);
            });
        }

        if (!empty($boLoc['trang_thai'])) {
            $query->where('trang_thai', $boLoc['trang_thai']);
        }

        $moiTrang = max(
            1,
            min(100, (int) ($boLoc['moi_trang'] ?? 10))
        );

        return $query
            ->orderByDesc('id')
            ->paginate($moiTrang)
            ->through(fn ($taiKhoan) => $this->duLieu($taiKhoan))
            ->toArray();
    }

    // 4. Thong ke tai khoan
    public function thongKe(): array
    {
        return [
            'tong_tai_khoan' => NguoiDung::count(),

            'customer' => NguoiDung::whereHas(
                'vaiTro',
                fn ($q) => $q->where('ma_vai_tro', 'customer')
            )->count(),

            'kitchen' => NguoiDung::whereHas(
                'vaiTro',
                fn ($q) => $q->where('ma_vai_tro', 'kitchen')
            )->count(),

            'admin' => NguoiDung::whereHas(
                'vaiTro',
                fn ($q) => $q->where('ma_vai_tro', 'admin')
            )->count(),

            'hoat_dong' => NguoiDung::where(
                'trang_thai', 'hoat_dong'
            )->count(),

            'bi_khoa' => NguoiDung::where(
                'trang_thai', 'bi_khoa'
            )->count()
        ];
    }

    // 5. Chi tiet tai khoan
    public function chiTiet(int $id): array
    {
        return $this->duLieu($this->timTaiKhoan($id));
    }

    // 6. Tao tai khoan
    public function them(array $duLieu): array
    {
        $vaiTro = VaiTro::where(
            'ma_vai_tro',
            $duLieu['vai_tro']
        )->firstOrFail();

        $taiKhoan = new NguoiDung();

        $taiKhoan->ho_ten = trim($duLieu['ho_ten']);
        $taiKhoan->email = mb_strtolower(trim($duLieu['email']));
        $taiKhoan->so_dien_thoai = $duLieu['so_dien_thoai'];
        $taiKhoan->mat_khau = Hash::make($duLieu['mat_khau']);
        $taiKhoan->vai_tro_id = $vaiTro->id;
        $taiKhoan->trang_thai = $duLieu['trang_thai'];

        try {
            $taiKhoan->save();
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages([
                'email' => ['Email này đã được sử dụng.']
            ]);
        }

        return $this->duLieu($taiKhoan->load('vaiTro'));
    }

    // 7. Cap nhat tai khoan
    public function capNhat(
        int $id,
        array $duLieu,
        int $adminId
    ): array
    {
        $taiKhoan = $this->timTaiKhoan($id);

        if ($id === $adminId) {
            if ($duLieu['vai_tro'] !== 'admin') {
                throw ValidationException::withMessages([
                    'vai_tro' => [
                        'Không được tự thay đổi vai trò quản trị.'
                    ]
                ]);
            }

            if ($duLieu['trang_thai'] !== 'hoat_dong') {
                throw ValidationException::withMessages([
                    'trang_thai' => [
                        'Không được tự khóa tài khoản của mình.'
                    ]
                ]);
            }
        }

        $vaiTro = VaiTro::where(
            'ma_vai_tro',
            $duLieu['vai_tro']
        )->firstOrFail();

        $taiKhoan->ho_ten = trim($duLieu['ho_ten']);
        $taiKhoan->email = mb_strtolower(trim($duLieu['email']));
        $taiKhoan->so_dien_thoai = $duLieu['so_dien_thoai'];
        $taiKhoan->vai_tro_id = $vaiTro->id;
        $taiKhoan->trang_thai = $duLieu['trang_thai'];

        if (!empty($duLieu['mat_khau'])) {
            $taiKhoan->mat_khau = Hash::make($duLieu['mat_khau']);
        }

        if ($taiKhoan->isDirty([
            'mat_khau',
            'vai_tro_id',
            'trang_thai'
        ])) {
            $taiKhoan->phien_ban_phien =
                (string) \Illuminate\Support\Str::uuid();
        }

        try {
            $taiKhoan->save();
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages([
                'email' => ['Email này đã được sử dụng.']
            ]);
        }

        return $this->duLieu(
            $taiKhoan->refresh()->load('vaiTro')
        );
    }

    // 8. Khoa hoac mo khoa tai khoan
    public function capNhatTrangThai(
        int $id,
        string $trangThai,
        int $adminId
    ): array
    {
        if ($id === $adminId && $trangThai !== 'hoat_dong') {
            throw ValidationException::withMessages([
                'trang_thai' => [
                    'Không được tự khóa tài khoản của mình.'
                ]
            ]);
        }

        $taiKhoan = $this->timTaiKhoan($id);

        $taiKhoan->trang_thai = $trangThai;

        if ($taiKhoan->isDirty('trang_thai')) {
            $taiKhoan->phien_ban_phien =
                (string) \Illuminate\Support\Str::uuid();
        }

        $taiKhoan->save();

        return $this->duLieu(
            $taiKhoan->refresh()->load('vaiTro')
        );
    }
}