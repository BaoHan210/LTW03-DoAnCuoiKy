<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DangKyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('terms') === 'agree') {
            $this->merge(['terms' => true]);
        }
    }

    public function rules(): array
    {
        return [
            'full_name' => [
                'required',
                'string',
                'min:2',
                'max:100'
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                'unique:nguoi_dung,email'
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^0[0-9]{9}$/'
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Mật khẩu không được vượt quá 72 byte.');
                    }
                }
            ],

            'confirm_password' => [
                'required',
                'string',
                'same:password'
            ],

            'terms' => [
                'required',
                'accepted'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' =>
                'Vui lòng nhập họ và tên.',

            'full_name.min' =>
                'Họ và tên phải có ít nhất 2 ký tự.',

            'full_name.max' =>
                'Họ và tên không được vượt quá 100 ký tự.',

            'email.required' =>
                'Vui lòng nhập email.',

            'email.email' =>
                'Email không đúng định dạng.',

            'email.max' =>
                'Email không được vượt quá 150 ký tự.',

            'email.unique' =>
                'Email này đã được đăng ký.',

            'phone.required' =>
                'Vui lòng nhập số điện thoại.',

            'phone.regex' =>
                'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.',

            'password.required' =>
                'Vui lòng nhập mật khẩu.',

            'password.min' =>
                'Mật khẩu phải có ít nhất 8 ký tự.',

            'password.max' =>
                'Mật khẩu không được vượt quá 72 ký tự.',

            'confirm_password.required' =>
                'Vui lòng xác nhận mật khẩu.',

            'confirm_password.same' =>
                'Mật khẩu xác nhận không khớp.',

            'terms.required' =>
                'Bạn phải đồng ý với điều khoản sử dụng.',

            'terms.accepted' =>
                'Bạn phải đồng ý với điều khoản sử dụng.'
        ];
    }
}