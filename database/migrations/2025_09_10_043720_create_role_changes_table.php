<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('role_changes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users');     // user yang diubah
            $t->string('old_role')->nullable();
            $t->string('new_role');
            $t->foreignId('changed_by')->constrained('users');  // admin yang mengubah
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('role_changes'); }
};