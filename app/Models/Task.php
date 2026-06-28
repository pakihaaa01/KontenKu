<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'leader_id',
        'team_id',
        'content_id',
        'description',
        'status',
        'due_date',
        'completed_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function leader()
    {
        return $this->belongsTo(LeadersProfile::class, 'leader_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function kontenTasks()
    {
        return $this->hasMany(KontenTask::class, 'task_id');
    }

    public function content()
    {
        return $this->belongsTo(Content::class, 'content_id');
    }
}