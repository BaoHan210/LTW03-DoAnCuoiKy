<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DangNhapRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('remember') === 'on') {
            $this->merge(['remember' => true]);
        }
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
                'max:150'
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Mật khẩu không hợp lệ.');
                    }
                }
            ],

            'remember' => [
                'sometimes',
                'boolean'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' =>
                'Vui lòng nhập email.',

            'email.email' =>
                'Email không đúng định dạng.',

            'email.max' =>
                'Email không được vượt quá 150 ký tự.',

            'password.required' =>
                'Vui lòng nhập mật khẩu.',

            'password.min' =>
                'Mật khẩu phải có ít nhất 8 ký tự.',

            'password.max' =>
                'Mật khẩu không hợp lệ.',

            'remember.boolean' =>
                'Giá trị ghi nhớ đăng nhập không hợp lệ.'
        ];
    }
}