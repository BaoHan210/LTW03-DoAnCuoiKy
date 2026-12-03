<?php

namespace App\Services;

use App\Models\NguoiDung;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

class AuthService
{
    // Đăng ký tài khoản
    public function dangKy(array $duLieu): NguoiDung
    {
        $vaiTro = VaiTro::where(
            'ma_vai_tro',
            'customer'
        )->firstOrFail();

        $nguoiDung = new NguoiDung();

        $nguoiDung->ho_ten = $duLieu['full_name'];
        $nguoiDung->email = $duLieu['email'];
        $nguoiDung->so_dien_thoai = $duLieu['phone'];

        $nguoiDung->mat_khau = Hash::make(
            $duLieu['password']
        );

        $nguoiDung->vai_tro_id = $vaiTro->id;
        $nguoiDung->trang_thai = 'hoat_dong';

        try {
            $nguoiDung->save();
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages([
                'email' => [
                    'Email này đã được đăng ký.'
                ]
            ]);
        }

        return $nguoiDung;
    }

    // Đăng nhập tài khoản
    public function dangNhap(
        array $duLieu,
        Request $request
    ): ?NguoiDung
    {
        $thongTin = [
            'email' => $duLieu['email'],
            'password' => $duLieu['password'],
            'trang_thai' => 'hoat_dong'
        ];

        $ghiNho = (bool) ($duLieu['remember'] ?? false);

        if (!Auth::attempt($thongTin, $ghiNho)) {
            return null;
        }

        $request->session()->regenerate();

        return Auth::user();
    }

    // Đăng xuất tài khoản
    public function dangXuat(Request $request): void
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
    }

    // Lấy người dùng hiện tại
    public function nguoiDungHienTai(
        Request $request
    ): ?Authenticatable
    {
        return $request->user();
    }
}