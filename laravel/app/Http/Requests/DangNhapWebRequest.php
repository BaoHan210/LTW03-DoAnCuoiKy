<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DangNhapWebRequest extends DangNhapRequest
{
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            redirect('/dang-nhap.html', 303)
                ->withErrors($validator)
                ->withInput($this->only('email'))
        );
    }
}
