<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $table = "schedule";

    protected $fillable = [
        'content_id',
        'schedule_time',
        'status',
    ];

    protected $casts = [
        'schedule_time' => 'datetime',
    ];

    public function Content()
    {
        return $this->belongsTo(Content::class, 'content_id');
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class, 'schedule_id');
    }
}