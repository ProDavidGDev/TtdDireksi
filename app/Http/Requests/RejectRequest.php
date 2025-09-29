<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class RejectRequest extends FormRequest
{
public function authorize(): bool { return $this->user() && $this->user()->role === 'director'; }
public function rules(): array
{
    return [
        'keterangan' => ['required','string','max:5000'],
    ];
}
}
