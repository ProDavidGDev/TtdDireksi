<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // LEGAL -> SECRETARY
            if (!Schema::hasColumn('documents','fwd_to_secretary_by')) {
                $table->unsignedBigInteger('fwd_to_secretary_by')->nullable();
                $table->foreign('fwd_to_secretary_by')->references('id')->on('users');
            }
            if (!Schema::hasColumn('documents','fwd_to_secretary_at')) {
                $table->timestamp('fwd_to_secretary_at')->nullable();
            }

            // SECRETARY -> DIRECTOR
            if (!Schema::hasColumn('documents','fwd_to_director_by')) {
                $table->unsignedBigInteger('fwd_to_director_by')->nullable();
                $table->foreign('fwd_to_director_by')->references('id')->on('users');
            }
            if (!Schema::hasColumn('documents','fwd_to_director_at')) {
                $table->timestamp('fwd_to_director_at')->nullable();
            }

            // Signature path (direktur)
            if (!Schema::hasColumn('documents','director_signature_path')) {
                $table->string('director_signature_path')->nullable();
            }

            // Pasca-ACC oleh Legal
            if (!Schema::hasColumn('documents','ttd_method')) {
                $table->enum('ttd_method', ['INTERNAL','EKSTERNAL'])->nullable();
            }

            // JANGAN renameColumn => cukup tambahkan 'pic' jika belum ada
            if (!Schema::hasColumn('documents','pic')) {
                $table->string('pic')->nullable();
            }

            if (!Schema::hasColumn('documents','is_stamped')) {
                $table->boolean('is_stamped')->nullable();
            }
            if (!Schema::hasColumn('documents','qr_required')) {
                $table->boolean('qr_required')->default(false);
            }
            if (!Schema::hasColumn('documents','qr_url')) {
                $table->string('qr_url')->nullable();
            }

            // Final status oleh Sekretaris
            if (!Schema::hasColumn('documents','sec_status')) {
                $table->enum('sec_status', ['PENDING','DONE','CANCEL'])->default('PENDING');
            }
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents','fwd_to_secretary_by')) {
                $table->dropForeign(['fwd_to_secretary_by']);
                $table->dropColumn('fwd_to_secretary_by');
            }
            if (Schema::hasColumn('documents','fwd_to_secretary_at')) $table->dropColumn('fwd_to_secretary_at');

            if (Schema::hasColumn('documents','fwd_to_director_by')) {
                $table->dropForeign(['fwd_to_director_by']);
                $table->dropColumn('fwd_to_director_by');
            }
            if (Schema::hasColumn('documents','fwd_to_director_at')) $table->dropColumn('fwd_to_director_at');

            if (Schema::hasColumn('documents','director_signature_path')) $table->dropColumn('director_signature_path');
            if (Schema::hasColumn('documents','ttd_method')) $table->dropColumn('ttd_method');
            if (Schema::hasColumn('documents','pic')) $table->dropColumn('pic');
            if (Schema::hasColumn('documents','is_stamped')) $table->dropColumn('is_stamped');
            if (Schema::hasColumn('documents','qr_required')) $table->dropColumn('qr_required');
            if (Schema::hasColumn('documents','qr_url')) $table->dropColumn('qr_url');
            if (Schema::hasColumn('documents','sec_status')) $table->dropColumn('sec_status');
        });
    }
};
