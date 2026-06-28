<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('team_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leader_id')->constrained('leaders_profile')->onDelete('cascade');
            $table->string('email');
            $table->string('token', 64)->unique();
            $table->json('data'); // Simpan data invitation (jobdesk, password, dll)
            $table->enum('status', ['pending', 'accepted', 'expired', 'cancelled'])->default('pending');
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('team_invitations');
    }
};