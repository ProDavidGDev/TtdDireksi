<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class ReleaseRequest extends FormRequest
{
public function authorize(): bool { return $this->user() && $this->user()->role === 'director'; }
public function rules(): array {
return [
'released_at' => ['required','date'],
'pc' => ['nullable','string','max:50'],
'attachment_signed_url' => ['nullable','url'],
];
}
}
