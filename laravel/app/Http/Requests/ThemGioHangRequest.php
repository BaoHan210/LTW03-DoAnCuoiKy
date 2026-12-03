<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemGioHangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mon_id' => [
                'required',
                'integer',
                'min:1',
                'exists:mon,id'
            ],

            'so_luong' => [
                'required',
                'integer',
                'min:1',
                'max:20'
            ],

            'tuy_chon' => [
                'sometimes',
                'array',
                'max:50'
            ],

            'tuy_chon.*' => [
                'required',
                'integer',
                'min:1',
                'distinct',
                'exists:tuy_chon,id'
            ],

            'ghi_chu' => [
                'nullable',
                'string',
                'max:500'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'mon_id.required' =>
                'Vui lòng chọn món.',

            'mon_id.exists' =>
                'Món ăn không tồn tại.',

            'so_luong.required' =>
                'Vui lòng nhập số lượng.',

            'so_luong.integer' =>
                'Số lượng phải là số nguyên.',

            'so_luong.min' =>
                'Số lượng tối thiểu là 1.',

            'so_luong.max' =>
                'Số lượng tối đa là 20.',

            'tuy_chon.array' =>
                'Danh sách tùy chọn không hợp lệ.',

            'tuy_chon.*.distinct' =>
                'Không được chọn trùng tùy chọn.',

            'tuy_chon.*.exists' =>
                'Tùy chọn không tồn tại.',

            'ghi_chu.max' =>
                'Ghi chú không được vượt quá 500 ký tự.'
        ];
    }
}