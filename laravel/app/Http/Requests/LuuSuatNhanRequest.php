<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LuuSuatNhanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user
            && $user->trang_thai === 'hoat_dong'
            && $user->vaiTro?->ma_vai_tro === 'admin';
    }

    public function rules(): array
    {
        return [
            'ngay_nhan' => [
                'required',
                'date_format:Y-m-d'
            ],

            'gio_bat_dau' => [
                'required',
                'date_format:H:i'
            ],

            'gio_ket_thuc' => [
                'required',
                'date_format:H:i',
                'after:gio_bat_dau'
            ],

            'so_don_toi_da' => [
                'required',
                'integer',
                'min:1',
                'max:500'
            ],

            'trang_thai' => [
                'required',
                'in:mo,dong'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'ngay_nhan.required' =>
                'Vui lòng chọn ngày nhận món.',

            'ngay_nhan.date_format' =>
                'Ngày nhận món không hợp lệ.',

            'gio_bat_dau.required' =>
                'Vui lòng nhập giờ bắt đầu.',

            'gio_bat_dau.date_format' =>
                'Giờ bắt đầu không hợp lệ.',

            'gio_ket_thuc.required' =>
                'Vui lòng nhập giờ kết thúc.',

            'gio_ket_thuc.date_format' =>
                'Giờ kết thúc không hợp lệ.',

            'gio_ket_thuc.after' =>
                'Giờ kết thúc phải sau giờ bắt đầu.',

            'so_don_toi_da.required' =>
                'Vui lòng nhập sức chứa tối đa.',

            'so_don_toi_da.integer' =>
                'Sức chứa phải là số nguyên.',

            'so_don_toi_da.min' =>
                'Sức chứa tối thiểu là 1 đơn.',

            'so_don_toi_da.max' =>
                'Sức chứa tối đa là 500 đơn.',

            'trang_thai.required' =>
                'Vui lòng chọn trạng thái.',

            'trang_thai.in' =>
                'Trạng thái khung giờ không hợp lệ.'
        ];
    }
}