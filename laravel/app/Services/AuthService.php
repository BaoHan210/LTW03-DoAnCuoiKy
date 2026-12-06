<?php

namespace App\Services;

use App\Models\NguoiDung;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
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
        $email = mb_strtolower(trim($duLieu['email']));

        $khoa = 'c7-login:' . hash('sha256', $email);

        // Giới hạn 5 lần đăng nhập sai trong 15 phút
        if (RateLimiter::tooManyAttempts($khoa, 5)) {
            $giay = RateLimiter::availableIn($khoa);

            Log::channel('bao_mat')->warning(
                'dang_nhap_sai',
                [
                    'email_hash' => hash('sha256', $email),
                    'ip' => $request->ip(),
                    'ly_do' => 'vuot_gioi_han',
                ]
            );

            abort(
                429,
                "Vui lòng thử lại sau {$giay} giây.",
                [
                    'Retry-After' => (string) $giay
                ]
            );
        }

        $thongTin = [
            'email' => $email,
            'password' => $duLieu['password'],
            'trang_thai' => 'hoat_dong'
        ];

        // Không sử dụng cookie ghi nhớ đăng nhập
        if (!Auth::attempt($thongTin, false)) {
            RateLimiter::hit($khoa, 900);

            Log::channel('bao_mat')->warning(
                'dang_nhap_sai',
                [
                    'email_hash' => hash('sha256', $email),
                    'ip' => $request->ip(),
                    'so_lan' => RateLimiter::attempts($khoa),
                ]
            );

            return null;
        }

        // Xóa bộ đếm khi đăng nhập thành công
        RateLimiter::clear($khoa);

        // Tạo lại mã phiên đăng nhập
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