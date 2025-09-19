<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('purpose');
            $table->text('purpose_description')->nullable();
            $table->enum('document_type', ['internal', 'eksternal']);
            $table->unsignedInteger('page_count');
            $table->date('sk_date')->nullable();
            $table->enum('submission_type', ['file', 'link']);
            $table->string('document_file_path')->nullable();
            $table->string('document_link')->nullable();
            $table->string('status')->default('submitted');
            $table->foreignId('claimed_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('feedback_notes')->nullable();
            $table->string('feedback_file_path')->nullable();
            $table->boolean('needs_stamp')->nullable();
            $table->string('director_signature_path')->nullable();
            $table->string('legal_signature_path')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->json('signature_meta')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('returned_to_unit_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documents');
    }
}
