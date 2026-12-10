<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CapNhatGioHangWebRequest extends CapNhatGioHangRequest
{
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(redirect('/gio-hang.html', 303)
            ->withErrors($validator)->withInput($this->only(['so_luong', 'ghi_chu'])));
    }
}
