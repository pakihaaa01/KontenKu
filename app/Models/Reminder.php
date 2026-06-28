<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $table = 'reminders';

    protected $fillable = [
        'schedule_id',
        'phone_number',
        'message',
        'reminder_minutes',
        'delivery_method',
        'status',
        'retry_count',
        'user_id',
        'error_message',
        'last_retry_at',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'last_retry_at' => 'datetime',
        'retry_count' => 'integer',
    ];

    protected $attributes = [
        'delivery_method' => 'whatsapp',
        'status' => 'pending',
        'retry_count' => 0,
    ];

    // Relationships
    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Helper methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isSent()
    {
        return $this->status === 'sent';
    }

    public function isFailed()
    {
        return $this->status === 'failed';
    }

    public function canRetry()
    {
        return $this->retry_count < 3;
    }

    public function markAsSent()
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
            'error_message' => null,
        ]);
    }

    public function markAsFailed($errorMessage = null)
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
            'last_retry_at' => now(),
        ]);
    }

    public function incrementRetry()
    {
        $this->increment('retry_count');
    }

    public function getFormattedPhoneNumberAttribute()
    {
        // Format phone number to international format
        $phone = preg_replace('/[^0-9]/', '', $this->phone_number);
        
        if (substr($phone, 0, 1) === '0') {
            return '+62' . substr($phone, 1);
        }
        
        if (substr($phone, 0, 2) === '62') {
            return '+' . $phone;
        }
        
        return '+62' . $phone;
    }
}
