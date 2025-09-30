<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null; // semua user login boleh, kontrol role ada di controller/middleware
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'employee_nik' => $this->employee_nik ? preg_replace('/\D+/', '', $this->employee_nik) : null,
            'needs_stamp'  => $this->boolean('needs_stamp'),
            'file_url'     => trim((string) $this->file_url) ?: null,
            'needed_at'    => $this->filled('needed_at') ? $this->needed_at : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'employee_nik'   => 'required|digits_between:4,32',
            'employee_name'  => 'required|string|max:150',
            'unit_name'      => 'required|string|max:150',

            'submitted_at'   => 'nullable|date',
            'sk_protap_date' => 'nullable|date',
            'needed_at'      => 'nullable|date',

            // dropdown INTERNAL / EKSTERNAL
            'doc_type'       => 'required|in:INTERNAL,EKSTERNAL',

            'doc_pages'      => 'required|integer|min:1|max:500',
            'purpose'        => 'required|string|max:150',
            'purpose_detail' => 'nullable|string|max:1000',

            'needs_stamp'    => 'required|boolean',

            // saat UPDATE tidak diwajibkan pilih salah satu; kalau ada, divalidasi
            'file_url'       => 'nullable|url',
            'file_upload'    => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'doc_type.in'      => 'Jenis dokumen harus INTERNAL atau EKSTERNAL.',
            'file_upload.mimes' => 'File harus PDF, DOC, DOCX, JPG, JPEG, atau PNG.',
        ];
    }
}
