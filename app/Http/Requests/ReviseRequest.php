<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class ReviseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // biar policy yang menentukan
    }

    public function rules(): array
    {
        return [
            'keterangan' => ['required','string','max:5000'],
        ];
    }
}

