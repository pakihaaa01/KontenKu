<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void {
        Schema::create('content', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->default(Str::uuid());
            $table->foreignId('leader_id')->constrained('leaders_profile')->onDelete('cascade');
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('content_category_id')->constrained('content_category')->onDelete('cascade');
            $table->enum('platform', ['tiktok', 'instagram']);
            $table->string('title', 200);
            $table->string('short_description', 255)->nullable();
            $table->text('description')->nullable();
            $table->json('hashtags')->nullable();
            $table->boolean('ai_generated')->default(false);
            $table->boolean('publish')->default(true);
            $table->enum('status', ['draft', 'scheduled', 'uploaded', 'archived'])->default('draft');
            $table->integer('estimated_duration_sec')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void {
        Schema::dropIfExists('content');
    }
};
