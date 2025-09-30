<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'doc_category')) {
                $table->enum('doc_category', ['SPO', 'MEMO'])->nullable()->after('doc_type');
            }
            if (!Schema::hasColumn('documents', 'is_cito')) {
                $table->boolean('is_cito')->default(false)->after('needed_at');
            }
            if (!Schema::hasColumn('documents', 'signature_color')) {
                $table->string('signature_color', 20)->nullable()->after('director_signature_path');
            }
            if (!Schema::hasColumn('documents', 'qr_token')) {
                $table->string('qr_token')->nullable()->after('qr_url');
            }
        });

        // Jadikan identitas karyawan opsional agar Legal/Sekretaris dapat melengkapinya belakangan
        DB::statement("ALTER TABLE documents MODIFY employee_nik VARCHAR(255) NULL");
        DB::statement("ALTER TABLE documents MODIFY employee_name VARCHAR(255) NULL");
        DB::statement("ALTER TABLE documents MODIFY unit_name VARCHAR(255) NULL");
    }

    public function down(): void
    {
        // Kembalikan kolom tambahan
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'qr_token')) {
                $table->dropColumn('qr_token');
            }
            if (Schema::hasColumn('documents', 'signature_color')) {
                $table->dropColumn('signature_color');
            }
            if (Schema::hasColumn('documents', 'is_cito')) {
                $table->dropColumn('is_cito');
            }
            if (Schema::hasColumn('documents', 'doc_category')) {
                $table->dropColumn('doc_category');
            }
        });

        // Paksa kembali menjadi NOT NULL dengan default string kosong agar migrasi turun tidak gagal
        DB::statement("ALTER TABLE documents MODIFY employee_nik VARCHAR(255) NOT NULL DEFAULT ''");
        DB::statement("ALTER TABLE documents MODIFY employee_name VARCHAR(255) NOT NULL DEFAULT ''");
        DB::statement("ALTER TABLE documents MODIFY unit_name VARCHAR(255) NOT NULL DEFAULT ''");
    }
};
