<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LuuNhomTuyChonRequest extends FormRequest
{
    public function authorize(): bool
    {
        $nguoiDung = $this->user();

        return $nguoiDung
            && $nguoiDung->trang_thai === 'hoat_dong'
            && $nguoiDung->vaiTro?->ma_vai_tro === 'admin';
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('ten'))) {
            $this->merge([
                'ten' => trim($this->input('ten'))
            ]);
        }
    }

    public function rules(): array
    {
        $unique = Rule::unique('nhom_tuy_chon', 'ten');

        if ($this->route('id') !== null) {
            $unique->ignore((int) $this->route('id'));
        }

        return [
            'ten' => [
                'required',
                'string',
                'max:100',
                $unique
            ],

            'mo_ta' => [
                'nullable',
                'string',
                'max:500'
            ],

            'hoat_dong' => [
                'required',
                'boolean'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'ten.required' =>
                'Vui lòng nhập tên nhóm tùy chọn.',

            'ten.unique' =>
                'Tên nhóm tùy chọn đã tồn tại.',

            'ten.max' =>
                'Tên nhóm không được vượt quá 100 ký tự.',

            'mo_ta.max' =>
                'Mô tả không được vượt quá 500 ký tự.',

            'hoat_dong.required' =>
                'Vui lòng chọn trạng thái hoạt động.',

            'hoat_dong.boolean' =>
                'Trạng thái hoạt động không hợp lệ.'
        ];
    }
}
