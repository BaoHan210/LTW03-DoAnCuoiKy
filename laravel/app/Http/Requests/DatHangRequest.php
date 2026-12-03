<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DatHangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'suat_nhan_id' => [
                'required',
                'integer',
                'min:1',
                'exists:suat_nhan,id'
            ],

            'hinh_thuc_nhan' => [
                'required',
                'in:tai_quay,giao_tan_noi'
            ],

            'vi_tri_giao' => [
                'required_if:hinh_thuc_nhan,giao_tan_noi',
                'nullable',
                'string',
                'max:255'
            ],

            'ghi_chu' => [
                'nullable',
                'string',
                'max:500'
            ],

            'phuong_thuc_thanh_toan' => [
                'required',
                'in:tien_mat,momo'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'suat_nhan_id.required' =>
                'Vui lòng chọn khung giờ nhận món.',

            'suat_nhan_id.exists' =>
                'Khung giờ nhận món không tồn tại.',

            'hinh_thuc_nhan.required' =>
                'Vui lòng chọn hình thức nhận món.',

            'hinh_thuc_nhan.in' =>
                'Hình thức nhận món không hợp lệ.',

            'vi_tri_giao.required_if' =>
                'Vui lòng nhập vị trí giao món.',

            'vi_tri_giao.max' =>
                'Vị trí giao không được vượt quá 255 ký tự.',

            'ghi_chu.max' =>
                'Ghi chú không được vượt quá 500 ký tự.',

            'phuong_thuc_thanh_toan.required' =>
                'Vui lòng chọn phương thức thanh toán.',

            'phuong_thuc_thanh_toan.in' =>
                'Phương thức thanh toán không hợp lệ.'
        ];
    }
}