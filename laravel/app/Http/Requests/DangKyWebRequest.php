<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DangKyWebRequest extends DangKyRequest
{
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            redirect('/dang-ky.html', 303)
                ->withErrors($validator)
                ->withInput($this->only(['full_name', 'email', 'phone', 'terms']))
        );
    }
}
