<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('leaders_profile')) {
            Schema::create('leaders_profile', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('niche_id')->nullable()->constrained('niche_account')->nullOnDelete();
                $table->string('tiktok_username', 100)->nullable();
                $table->string('instagram_username', 100)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('leaders_profile');
    }
};
