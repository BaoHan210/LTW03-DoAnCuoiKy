<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DoiMatKhauRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (!$user) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Bạn chưa đăng nhập.',
                    'errors' => (object) []
                ], 401)
            );
        }

        if (
            $user->trang_thai !== 'hoat_dong'
            || !in_array(
                $user->vaiTro?->ma_vai_tro,
                ['customer', 'kitchen', 'admin'],
                true
            )
        ) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Tài khoản không có quyền thực hiện.',
                    'errors' => (object) []
                ], 403)
            );
        }

        return true;
    }

    public function rules(): array
    {
        $kiemTraByte = function ($attribute, $value, $fail) {
            if (is_string($value) && strlen($value) > 72) {
                $fail('Mật khẩu không được vượt quá 72 byte.');
            }
        };

        return [
            'current_password' => [
                'bail',
                'required',
                'string',
                'min:8',
                'max:72',
                $kiemTraByte
            ],

            'password' => [
                'bail',
                'required',
                'string',
                'min:8',
                'max:72',
                'different:current_password',
                'confirmed',
                $kiemTraByte
            ],

            'password_confirmation' => [
                'required',
                'string',
                'max:72',
                $kiemTraByte
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' =>
                'Vui lòng nhập mật khẩu hiện tại.',

            'current_password.min' =>
                'Mật khẩu hiện tại không hợp lệ.',

            'password.required' =>
                'Vui lòng nhập mật khẩu mới.',

            'password.min' =>
                'Mật khẩu mới phải có ít nhất 8 ký tự.',

            'password.max' =>
                'Mật khẩu mới không được vượt quá 72 ký tự.',

            'password.different' =>
                'Mật khẩu mới phải khác mật khẩu hiện tại.',

            'password.confirmed' =>
                'Xác nhận mật khẩu mới không khớp.',

            'password_confirmation.required' =>
                'Vui lòng xác nhận mật khẩu mới.'
        ];
    }
}
