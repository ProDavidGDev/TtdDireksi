<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

class AddNeededAtAndDocCategoryToDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'doc_category')) {
                $table->enum('doc_category', ['SPO', 'MEMO'])->default('SPO');
            }

            if (!Schema::hasColumn('documents', 'needed_at')) {
                $table->date('needed_at')->nullable();
            }

            if (!Schema::hasColumn('documents', 'is_cito')) {
                $table->boolean('is_cito')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'doc_category')) {
                $table->dropColumn('doc_category');
            }

            if (Schema::hasColumn('documents', 'needed_at')) {
                $table->dropColumn('needed_at');
            }

            if (Schema::hasColumn('documents', 'is_cito')) {
                $table->dropColumn('is_cito');
            }
        });
    }
}
