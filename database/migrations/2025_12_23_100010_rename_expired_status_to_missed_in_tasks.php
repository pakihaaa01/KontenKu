<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        // Only run raw enum change on MySQL to avoid SQLite issues in tests
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE `tasks` MODIFY COLUMN `status` ENUM('To Do','In Progress','Done','Missed') NOT NULL DEFAULT 'To Do'");
    }

    public function down(): void {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE `tasks` MODIFY COLUMN `status` ENUM('To Do','In Progress','Done','Expired') NOT NULL DEFAULT 'To Do'");
    }
};
