<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('documents', function (Blueprint $t) {
            if (!Schema::hasColumn('documents','resubmitted_at')) {
                $t->timestamp('resubmitted_at')->nullable()->after('submitted_at');
            }
        });
    }
    public function down(): void {
        Schema::table('documents', function (Blueprint $t) {
            $t->dropColumn('resubmitted_at');
        });
    }
};