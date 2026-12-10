<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DatHangWebRequest extends DatHangRequest
{
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(redirect('/dat-hang.html', 303)
            ->withErrors($validator)->withInput($this->only(['suat_nhan_id', 'hinh_thuc_nhan', 'vi_tri_giao', 'ghi_chu'])));
    }
}
