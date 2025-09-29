<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $t) {
            if (!Schema::hasColumn('documents','delivered_by')) {
                $t->unsignedBigInteger('delivered_by')->nullable()->after('released_at');
            }
            if (!Schema::hasColumn('documents','delivered_at')) {
                $t->timestamp('delivered_at')->nullable()->after('delivered_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $t) {
            if (Schema::hasColumn('documents','delivered_at')) $t->dropColumn('delivered_at');
            if (Schema::hasColumn('documents','delivered_by')) $t->dropColumn('delivered_by');
        });
    }
};
