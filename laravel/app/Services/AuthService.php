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
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Exceptions\HttpResponseException;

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

        $request->session()->put(
            'phien_ban_phien',
            (string) Auth::user()->phien_ban_phien
        );

        return Auth::user();
    }


        // HT03 - Doi mat khau ca nhan
        public function doiMatKhau(
            array $duLieu,
            Request $request
        ): void {
            $userId = $request->user()->getAuthIdentifier();

            DB::transaction(function () use (
                $userId,
                $duLieu
            ) {
                $nguoiDung = NguoiDung::whereKey($userId)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$nguoiDung
                    || $nguoiDung->trang_thai !== 'hoat_dong'
                    || !in_array(
                        $nguoiDung->vaiTro?->ma_vai_tro,
                        ['customer', 'kitchen', 'admin'],
                        true
                    )
                ) {
                    throw new HttpResponseException(
                        response()->json([
                            'success' => false,
                            'message' => 'Tài khoản không hoạt động.',
                            'errors' => (object) []
                        ], 403)
                    );
                }

                // Kiem tra mat khau hien tai
                if (!Hash::check(
                    $duLieu['current_password'],
                    $nguoiDung->getAuthPassword()
                )) {
                    throw ValidationException::withMessages([
                        'current_password' => [
                            'Mật khẩu hiện tại không chính xác.'
                        ]
                    ]);
                }

                // Khong cho su dung lai mat khau hien tai
                if (Hash::check(
                    $duLieu['password'],
                    $nguoiDung->getAuthPassword()
                )) {
                    throw ValidationException::withMessages([
                        'password' => [
                            'Mật khẩu mới phải khác mật khẩu hiện tại.'
                        ]
                    ]);
                }

                // Bam mat khau moi truoc khi luu
                $nguoiDung->mat_khau = Hash::make(
                    $duLieu['password']
                );

                $nguoiDung->phien_ban_phien =
                    (string) \Illuminate\Support\Str::uuid();

                $nguoiDung->save();

            }, 3);

            // Huy phien hien tai va yeu cau dang nhap lai
            $this->dangXuat($request);

            // Ghi log bao mat, khong ghi mat khau
            Log::channel('bao_mat')->info(
                'doi_mat_khau_thanh_cong',
                [
                    'nguoi_dung_id' => $userId,
                    'ip' => $request->ip()
                ]
            );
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