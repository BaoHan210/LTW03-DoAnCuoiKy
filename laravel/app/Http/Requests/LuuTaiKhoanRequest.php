<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LuuTaiKhoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user
            && $user->trang_thai === 'hoat_dong'
            && $user->vaiTro?->ma_vai_tro === 'admin';
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge([
                'email' => mb_strtolower(
                    trim($this->input('email'))
                )
            ]);
        }

        if (is_string($this->input('ho_ten'))) {
            $this->merge([
                'ho_ten' => trim($this->input('ho_ten'))
            ]);
        }
    }

    public function rules(): array
    {
        $emailRule = Rule::unique('nguoi_dung', 'email');

        if ($this->isMethod('PUT')) {
            $emailRule->ignore((int) $this->route('id'));
        }

        return [
            'ho_ten' => [
                'required',
                'string',
                'min:2',
                'max:100'
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                $emailRule
            ],

            'so_dien_thoai' => [
                'required',
                'string',
                'regex:/^0[0-9]{9}$/'
            ],

            'mat_khau' => [
                $this->isMethod('POST')
                    ? 'required'
                    : 'nullable',
                'string',
                'min:8',
                'max:72',

                function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Mật khẩu không được vượt quá 72 byte.');
                    }
                }
            ],

            'vai_tro' => [
                'required',
                Rule::in(['customer', 'kitchen', 'admin']),
                Rule::exists('vai_tro', 'ma_vai_tro')
            ],

            'trang_thai' => [
                'required',
                Rule::in(['hoat_dong', 'bi_khoa'])
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'ho_ten.min' => 'Họ tên phải có ít nhất 2 ký tự.',
            'ho_ten.max' => 'Họ tên không vượt quá 100 ký tự.',

            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng.',

            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.regex' =>
                'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng 0.',

            'mat_khau.required' => 'Vui lòng nhập mật khẩu.',
            'mat_khau.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'mat_khau.max' => 'Mật khẩu không vượt quá 72 ký tự.',

            'vai_tro.required' => 'Vui lòng chọn vai trò.',
            'vai_tro.in' => 'Vai trò không hợp lệ.',
            'vai_tro.exists' => 'Vai trò không tồn tại.',

            'trang_thai.required' => 'Vui lòng chọn trạng thái.',
            'trang_thai.in' => 'Trạng thái tài khoản không hợp lệ.'
        ];
    }
}
