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
        Schema::table('reminders', function (Blueprint $table) {
            // Make sent_at column nullable to allow NULL values
            // This fixes the error: Field 'sent_at' doesn't have a default value
            $table->timestamp('sent_at')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            // Revert sent_at to NOT NULL (though this might cause issues again)
            $table->timestamp('sent_at')->nullable(false)->change();
        });
    }
};
