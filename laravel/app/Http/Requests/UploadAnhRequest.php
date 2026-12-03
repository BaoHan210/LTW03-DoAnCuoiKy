<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadAnhRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hinh_anh' => [
                'bail',
                'required',
                'file',
                'max:2048',
                'image',
                'mimetypes:image/jpeg,image/png,image/webp',
                'extensions:jpg,jpeg,png,webp',
                'dimensions:max_width=3000,max_height=3000'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'hinh_anh.required' =>
                'Vui lòng chọn hình ảnh.',

            'hinh_anh.file' =>
                'Tệp tải lên không hợp lệ.',

            'hinh_anh.uploaded' =>
                'Không thể tải ảnh lên máy chủ.',

            'hinh_anh.image' =>
                'Tệp tải lên phải là hình ảnh.',

            'hinh_anh.mimetypes' =>
                'Chỉ chấp nhận ảnh JPG, PNG hoặc WebP.',

            'hinh_anh.extensions' =>
                'Phần mở rộng của ảnh không hợp lệ.',

            'hinh_anh.max' =>
                'Dung lượng ảnh không được vượt quá 2 MB.',

            'hinh_anh.dimensions' =>
                'Kích thước ảnh tối đa là 3000 x 3000 pixel.'
        ];
    }
}