<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null; // sudah di-protect oleh auth middleware
    }

    // Opsional tapi bagus: rapikan input sebelum divalidasi
    protected function prepareForValidation(): void
    {
        $this->merge([
            'employee_nik' => $this->employee_nik ? preg_replace('/\D+/', '', $this->employee_nik) : null,
            'needs_stamp'  => $this->boolean('needs_stamp'),
            'file_url'     => trim((string) $this->file_url) ?: null,
            'needed_at'    => $this->filled('needed_at') ? $this->needed_at : null,
            'doc_category' => $this->doc_category ? strtoupper($this->doc_category) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'employee_nik'    => 'required|digits_between:4,32',
            'employee_name'   => 'required|string|max:150',
            'unit_name'       => 'required|string|max:150',

            'submitted_at'    => 'nullable|date',
            'sk_protap_date'  => 'nullable|date',
            'needed_at'       => 'nullable|date',
            'needed_at'       => 'required|date',

            // INTERNAL / EKSTERNAL
            'doc_type'        => 'required|in:INTERNAL,EKSTERNAL',
            'doc_category'    => 'required|in:SPO,MEMO',

            'doc_pages'       => 'required|integer|min:1|max:500',
            'purpose'         => 'required|string|max:150',
            'purpose_detail'  => 'nullable|string|max:1000',

            'needs_stamp'     => 'required|boolean',

            // Wajib pilih salah satu: upload ATAU link
            'file_upload'     => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240|required_without:file_url',
            'file_url'        => 'nullable|url|required_without:file_upload',
        ];
    }

    // Opsional: pesan error yang lebih ramah
    public function messages(): array
    {
        return [
            'doc_type.in'                   => 'Jenis dokumen harus INTERNAL atau EKSTERNAL.',
            'doc_category.in'               => 'Kategori dokumen harus SPO atau MEMO.',
            'file_upload.required_without'  => 'Unggah file atau isi tautan dokumen.',
            'file_url.required_without'     => 'Unggah file atau isi tautan dokumen.',
            'file_upload.mimes'             => 'Format file harus PDF, DOC, DOCX, JPG, JPEG, atau PNG.',
        ];
    }
}
