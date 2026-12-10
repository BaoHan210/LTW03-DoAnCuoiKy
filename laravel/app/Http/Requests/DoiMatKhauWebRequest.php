<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DoiMatKhauWebRequest extends DoiMatKhauRequest
{
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            redirect('/doi-mat-khau.html', 303)->withErrors($validator)
        );
    }

    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            throw new HttpResponseException(
                redirect('/dang-nhap.html', 303)
                    ->with('thong_bao', 'Vui lòng đăng nhập.')
            );
        }

        abort_unless(
            $user->trang_thai === 'hoat_dong'
            && in_array($user->vaiTro?->ma_vai_tro, ['customer', 'kitchen', 'admin'], true),
            403
        );

        return true;
    }
}
