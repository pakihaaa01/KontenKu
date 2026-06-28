<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('files_media', function (Blueprint $table) {
            $table->id();
            $table->char('hash', 64)->unique();
            $table->string('path', 255);
            $table->enum('type', ['image', 'video', 'thumbnail', 'other']);
            $table->string('mime_type', 100);
            $table->bigInteger('size');
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('files_media');
    }
};
