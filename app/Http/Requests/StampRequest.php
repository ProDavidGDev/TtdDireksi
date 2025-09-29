<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class StampRequest extends FormRequest
{
public function authorize(): bool { return $this->user() && in_array($this->user()->role,['head_legal']); }
public function rules(): array {
return [
'attachment_signed_url' => ['nullable','url'],
];
}
}
