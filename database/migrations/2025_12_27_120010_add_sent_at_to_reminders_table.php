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
            // Check if column exists first to avoid duplicate column error
            if (!Schema::hasColumn('reminders', 'sent_at')) {
                $table->timestamp('sent_at')->nullable(true)->after('last_retry_at')->comment('When the reminder was successfully sent');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            if (Schema::hasColumn('reminders', 'sent_at')) {
                $table->dropColumn('sent_at');
            }
        });
    }
};

