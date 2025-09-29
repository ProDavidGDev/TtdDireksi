<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class ApproveRequest extends FormRequest
{
public function authorize(): bool { return $this->user() && $this->user()->role === 'director'; }
public function rules(): array {
return [
'approval_place' => ['required','string','max:150'],
'approved_at' => ['required','date'],
'ttd_type' => ['required','in:BASAH,KERING'],
'attachment_signed_url' => ['nullable','url'],
];
}
}
