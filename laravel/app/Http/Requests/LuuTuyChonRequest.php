<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LuuTuyChonRequest extends FormRequest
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
        $unique = Rule::unique('tuy_chon', 'ten')
            ->where(function ($query) {
                return $query->where(
                    'nhom_tuy_chon_id',
                    $this->input('nhom_tuy_chon_id')
                );
            });

        if ($this->route('id') !== null) {
            $unique->ignore((int) $this->route('id'));
        }

        return [
            'nhom_tuy_chon_id' => [
                'required',
                'integer',
                'exists:nhom_tuy_chon,id'
            ],

            'ten' => [
                'required',
                'string',
                'max:100',
                $unique
            ],

            'gia_them' => [
                'required',
                'integer',
                'min:0',
                'max:100000000'
            ],

            'hoat_dong' => [
                'required',
                'boolean'
            ],

            'thu_tu' => [
                'required',
                'integer',
                'min:0',
                'max:100000'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'nhom_tuy_chon_id.required' =>
                'Vui lòng chọn nhóm tùy chọn.',

            'nhom_tuy_chon_id.exists' =>
                'Nhóm tùy chọn không tồn tại.',

            'ten.required' =>
                'Vui lòng nhập tên lựa chọn.',

            'ten.unique' =>
                'Tên lựa chọn đã tồn tại trong nhóm này.',

            'ten.max' =>
                'Tên lựa chọn không được vượt quá 100 ký tự.',

            'gia_them.required' =>
                'Vui lòng nhập giá cộng thêm.',

            'gia_them.integer' =>
                'Giá cộng thêm phải là số nguyên.',

            'gia_them.min' =>
                'Giá cộng thêm không được âm.',

            'gia_them.max' =>
                'Giá cộng thêm vượt quá giới hạn cho phép.',

            'thu_tu.integer' =>
                'Thứ tự phải là số nguyên.',

            'thu_tu.min' =>
                'Thứ tự không được âm.',

            'hoat_dong.boolean' =>
                'Trạng thái hoạt động không hợp lệ.'
        ];
    }
}
