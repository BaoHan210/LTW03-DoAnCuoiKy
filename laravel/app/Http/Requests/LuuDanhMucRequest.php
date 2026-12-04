<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LuuDanhMucRequest extends FormRequest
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
        $id = $this->route('id');

        $uniqueTen = Rule::unique('danh_muc', 'ten');

        if ($id !== null) {
            $uniqueTen->ignore((int) $id);
        }

        return [
            'ten' => [
                'required',
                'string',
                'max:100',
                $uniqueTen
            ],

            'mo_ta' => [
                'nullable',
                'string',
                'max:500'
            ],

            'thu_tu' => [
                'required',
                'integer',
                'min:0',
                'max:100000'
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
                'Vui lòng nhập tên danh mục.',

            'ten.string' =>
                'Tên danh mục không hợp lệ.',

            'ten.max' =>
                'Tên danh mục không được vượt quá 100 ký tự.',

            'ten.unique' =>
                'Tên danh mục đã tồn tại.',

            'mo_ta.string' =>
                'Mô tả không hợp lệ.',

            'mo_ta.max' =>
                'Mô tả không được vượt quá 500 ký tự.',

            'thu_tu.required' =>
                'Vui lòng nhập thứ tự hiển thị.',

            'thu_tu.integer' =>
                'Thứ tự phải là số nguyên.',

            'thu_tu.min' =>
                'Thứ tự không được nhỏ hơn 0.',

            'thu_tu.max' =>
                'Thứ tự không được vượt quá 100000.',

            'hoat_dong.required' =>
                'Vui lòng chọn trạng thái hoạt động.',

            'hoat_dong.boolean' =>
                'Trạng thái hoạt động không hợp lệ.'
        ];
    }
}
