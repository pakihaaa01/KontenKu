<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add content_ideas column to content table
        Schema::table('content', function (Blueprint $table) {
            $table->text('content_ideas')->nullable()->after('hashtags');
        });

        // Create content_images table for additional images
        Schema::create('content_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_id')->constrained('content')->onDelete('cascade');
            $table->string('image_path');
            $table->string('file_name');
            $table->string('original_name')->nullable();
            $table->integer('file_size')->nullable();
            $table->string('mime_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop content_images table
        Schema::dropIfExists('content_images');

        // Remove content_ideas column from contents table
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn('content_ideas');
        });
    }
};

