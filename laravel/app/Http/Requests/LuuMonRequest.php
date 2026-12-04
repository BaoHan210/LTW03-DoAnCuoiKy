<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class LuuMonRequest extends FormRequest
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
        $duLieu = [];

        if (is_string($this->input('ma_mon'))) {
            $duLieu['ma_mon'] = strtoupper(
                trim($this->input('ma_mon'))
            );
        }

        if (is_string($this->input('ten'))) {
            $duLieu['ten'] = trim($this->input('ten'));
        }

        $this->merge($duLieu);
    }

    public function rules(): array
    {
        $id = $this->route('id');

        $uniqueMaMon = Rule::unique('mon', 'ma_mon');

        if ($id !== null) {
            $uniqueMaMon->ignore((int) $id);
        }

        return [
            'ma_mon' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                $uniqueMaMon
            ],

            'ten' => [
                'required',
                'string',
                'max:150'
            ],

            'danh_muc_id' => [
                'required',
                'integer',
                'exists:danh_muc,id'
            ],

            'gia' => [
                'required',
                'integer',
                'min:1000',
                'max:100000000'
            ],

            'mo_ta' => [
                'nullable',
                'string',
                'max:1000'
            ],

            'tinh_trang' => [
                'required',
                Rule::in([
                    'dang_kinh_doanh',
                    'tam_het',
                    'ngung_kinh_doanh'
                ])
            ],

            // Nhom tuy chon gan voi mon an

            'nhom_tuy_chon' => [
                'present',
                'array',
                'max:50'
            ],

            'nhom_tuy_chon.*.id' => [
                'required',
                'integer',
                'distinct',
                'exists:nhom_tuy_chon,id'
            ],

            'nhom_tuy_chon.*.bat_buoc' => [
                'required',
                'boolean'
            ],

            'nhom_tuy_chon.*.so_luong_toi_thieu' => [
                'required',
                'integer',
                'min:0',
                'max:100'
            ],

            'nhom_tuy_chon.*.so_luong_toi_da' => [
                'required',
                'integer',
                'min:0',
                'max:100'
            ],

            'nhom_tuy_chon.*.thu_tu' => [
                'required',
                'integer',
                'min:0',
                'max:100000'
            ]
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {

                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                foreach (
                    $this->input('nhom_tuy_chon', [])
                    as $i => $nhom
                ) {
                    $toiThieu = (int)
                        $nhom['so_luong_toi_thieu'];

                    $toiDa = (int)
                        $nhom['so_luong_toi_da'];

                    if ($toiThieu > $toiDa) {
                        $validator->errors()->add(
                            "nhom_tuy_chon.$i.so_luong_toi_thieu",
                            'Số lượng tối thiểu không được lớn hơn tối đa.'
                        );
                    }

                    if ($nhom['bat_buoc'] && $toiDa < 1) {
                        $validator->errors()->add(
                            "nhom_tuy_chon.$i.so_luong_toi_da",
                            'Nhóm bắt buộc phải cho phép ít nhất một lựa chọn.'
                        );
                    }
                }
            }
        ];
    }

    public function messages(): array
    {
        return [
            'ma_mon.required' =>
                'Vui lòng nhập mã món ăn.',

            'ma_mon.unique' =>
                'Mã món ăn đã tồn tại.',

            'ma_mon.regex' =>
                'Mã món chỉ chứa chữ cái, số, dấu gạch ngang hoặc gạch dưới.',

            'ma_mon.max' =>
                'Mã món không được vượt quá 50 ký tự.',

            'ten.required' =>
                'Vui lòng nhập tên món ăn.',

            'ten.max' =>
                'Tên món không được vượt quá 150 ký tự.',

            'danh_muc_id.required' =>
                'Vui lòng chọn danh mục.',

            'danh_muc_id.exists' =>
                'Danh mục không tồn tại.',

            'gia.required' =>
                'Vui lòng nhập giá bán.',

            'gia.integer' =>
                'Giá bán phải là số nguyên.',

            'gia.min' =>
                'Giá bán phải từ 1.000 đồng trở lên.',

            'gia.max' =>
                'Giá bán vượt quá giới hạn cho phép.',

            'mo_ta.max' =>
                'Mô tả không được vượt quá 1.000 ký tự.',

            'tinh_trang.in' =>
                'Trạng thái kinh doanh không hợp lệ.',

            'nhom_tuy_chon.*.id.distinct' =>
                'Không được chọn trùng nhóm tùy chọn.',

            'nhom_tuy_chon.*.id.exists' =>
                'Nhóm tùy chọn không tồn tại.'
        ];
    }
}
