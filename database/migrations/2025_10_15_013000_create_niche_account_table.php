<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('niche_account', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->boolean('publish')->default(true);
            $table->integer('total_used')->default(0);
            $table->timestamps();
        });
    }


    public function down(): void {
        Schema::dropIfExists('niche_account');
    }
};
