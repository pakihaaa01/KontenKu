<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ai_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('content_id')->nullable()->constrained('content')->onDelete('set null');
            $table->enum('platform', ['tiktok', 'instagram']);
            $table->string('keyword', 255);
            $table->text('judul_rekomendasi');
            $table->text('hashtag_rekomendasi');
            $table->text('deskripsi_rekomendasi');
            $table->text('skenario');
            $table->boolean('saved_as_draft')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void {
        Schema::dropIfExists('ai_generations');
    }
};
