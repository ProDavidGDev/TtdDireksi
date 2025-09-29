<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            // Identitas pengaju (diisi unit)
            $table->string('employee_nik');     // simpan string agar leading zero aman
            $table->string('employee_name');
            $table->string('unit_name');

            // Metadata pengajuan
            $table->timestamp('submitted_at');  // waktu pengajuan (server)
            $table->date('sk_protap_date')->nullable();

            // Detail dokumen
            $table->string('doc_type');
            $table->unsignedInteger('doc_pages');
            $table->string('purpose');
            $table->text('purpose_detail')->nullable();

            // Lampiran
            $table->string('file_url')->nullable();              // link Google Drive sumber
            $table->string('attachment_signed_url')->nullable(); // link hasil TTD (nanti)

            // Status direktur
            $table->string('status')->default('PENDING'); // PENDING|REVISI|REJECTED|ACCEPTED
            $table->enum('ttd_type', ['BASAH','KERING'])->nullable();
            $table->boolean('needs_stamp')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->string('approval_place')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->string('pc')->nullable();
            $table->text('keterangan')->nullable(); // wajib jika REVISI

            // Pelacakan aktor
            $table->foreignId('created_by')->constrained('users');   // pengaju (unit)
            $table->foreignId('submitted_by')->nullable()->constrained('users'); // juga pengaju (unit)
            $table->foreignId('approved_by')->nullable()->constrained('users');  // direktur
            $table->foreignId('stamp_added_by')->nullable()->constrained('users');
            $table->timestamp('stamp_added_at')->nullable();

            // Mekanisme forward ke Direktur
            $table->foreignId('forwarded_by')->nullable()->constrained('users'); // head_legal/secretary
            $table->timestamp('forwarded_at')->nullable(); // null = belum boleh dilihat direktur

            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('documents');
    }
};
