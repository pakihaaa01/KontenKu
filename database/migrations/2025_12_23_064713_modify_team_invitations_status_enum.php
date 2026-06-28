<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Only run raw ALTER statements on MySQL to avoid SQLite incompatibilities during testing
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE team_invitations MODIFY COLUMN status ENUM('pending', 'accepted', 'expired', 'cancelled', 'failed') DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE team_invitations MODIFY COLUMN status ENUM('pending', 'accepted', 'expired', 'cancelled') DEFAULT 'pending'");
        }
    }
};
