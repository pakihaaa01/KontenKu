<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            // Add new columns for WhatsApp reminder functionality
            $table->string('phone_number')->nullable()->after('schedule_id');
            $table->text('message')->nullable()->after('phone_number');
            $table->enum('status', ['pending', 'sent', 'failed', 'retry', 'cancelled'])->default('pending')->after('message');
            $table->integer('retry_count')->default(0)->after('status');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade')->after('retry_count');
            $table->text('error_message')->nullable()->after('user_id');
            $table->timestamp('last_retry_at')->nullable()->after('error_message');
            
            // Update existing columns to make them more flexible
            $table->dropColumn('sent_via'); // Remove old enum
            $table->enum('delivery_method', ['whatsapp', 'email'])->default('whatsapp')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->dropColumn([
                'phone_number', 'message', 'status', 'retry_count', 
                'user_id', 'error_message', 'last_retry_at', 'delivery_method'
            ]);
            $table->enum('sent_via', ['whatsapp', 'email'])->after('schedule_id');
        });
    }
};
