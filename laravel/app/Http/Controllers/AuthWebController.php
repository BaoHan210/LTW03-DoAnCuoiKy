<?php

namespace App\Http\Controllers;

use App\Http\Requests\DangKyWebRequest;
use App\Http\Requests\DangNhapWebRequest;
use App\Http\Requests\DoiMatKhauWebRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthWebController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function dangKy(DangKyWebRequest $request): RedirectResponse
    {
        try {
            $this->authService->dangKy($request->validated());
        } catch (ValidationException $e) {
            return redirect('/dang-ky.html', 303)
                ->withErrors($e->errors())
                ->withInput($request->only(['full_name', 'email', 'phone', 'terms']));
        }

        return redirect('/dang-nhap.html', 303)
            ->with('thong_bao', 'Đăng ký tài khoản thành công. Vui lòng đăng nhập.');
    }

    public function dangNhap(DangNhapWebRequest $request): RedirectResponse
    {
        $user = $this->authService->dangNhap($request->validated(), $request);
        if (!$user) {
            return redirect('/dang-nhap.html', 303)
                ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác, hoặc tài khoản không hoạt động.'])
                ->withInput($request->only('email'));
        }

        $url = match ($user->vaiTro?->ma_vai_tro) {
            'customer' => '/danh-sach.html',
            'kitchen' => '/bep.html',
            'admin' => '/quan-tri/index.html',
            default => null,
        };
        if ($url === null) {
            $this->authService->dangXuat($request);
            abort(403);
        }

        return redirect($url, 303)->with('thong_bao', 'Đăng nhập thành công.');
    }

    public function dangXuat(Request $request): RedirectResponse
    {
        $this->authService->dangXuat($request);
        return redirect('/dang-nhap.html', 303)->with('thong_bao', 'Đăng xuất thành công.');
    }

    public function doiMatKhau(DoiMatKhauWebRequest $request): RedirectResponse
    {
        try {
            $this->authService->doiMatKhau($request->validated(), $request);
        } catch (ValidationException $e) {
            return redirect('/doi-mat-khau.html', 303)->withErrors($e->errors());
        }
        return redirect('/dang-nhap.html', 303)
            ->with('thong_bao', 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại.');
    }
}
