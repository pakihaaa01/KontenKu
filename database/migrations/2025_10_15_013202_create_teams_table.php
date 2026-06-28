<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            // leader_id references leaders_profile but add as non-constrained key to avoid migration ordering issues
            $table->unsignedBigInteger('leader_id');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('jobdesk');
            $table->string('readable_password', 255);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('teams');
    }
};
