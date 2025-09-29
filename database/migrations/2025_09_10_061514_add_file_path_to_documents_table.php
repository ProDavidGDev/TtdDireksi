<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('documents', function (Blueprint $t) {
            if (!Schema::hasColumn('documents','file_path')) {
                $t->string('file_path')->nullable(); // simpan path file lokal (public disk)
            }
        });
    }
    public function down(): void {
        Schema::table('documents', function (Blueprint $t) {
            if (Schema::hasColumn('documents','file_path')) $t->dropColumn('file_path');
        });
    }
};
