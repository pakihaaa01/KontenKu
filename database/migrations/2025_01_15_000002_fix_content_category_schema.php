<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Check what columns exist and fix the content_category table
        Schema::table('content_category', function (Blueprint $table) {
            // First check if both 'name' and 'nama' exist
            $columns = \DB::getSchemaBuilder()->getColumnListing('content_category');
            
            if (in_array('name', $columns) && in_array('nama', $columns)) {
                // Both columns exist, drop the 'name' column and keep 'nama'
                $table->dropColumn('name');
            } elseif (in_array('name', $columns) && !in_array('nama', $columns)) {
                // Only 'name' exists, rename it to 'nama'
                $table->renameColumn('name', 'nama');
            }
            // If only 'nama' exists, no action needed
        });
    }

    public function down(): void
    {
        // Revert the changes
        Schema::table('content_category', function (Blueprint $table) {
            $columns = \DB::getSchemaBuilder()->getColumnListing('content_category');
            
            if (in_array('nama', $columns) && !in_array('name', $columns)) {
                // If only 'nama' exists, rename it back to 'name'
                $table->renameColumn('nama', 'name');
            } elseif (!in_array('name', $columns)) {
                // If 'name' doesn't exist, add it back with the data from 'nama'
                $table->string('name', 100);
                
                // Copy data from 'nama' to 'name' if data exists
                \DB::statement('UPDATE content_category SET name = nama WHERE name IS NULL');
            }
        });
    }
};
