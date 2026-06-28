<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'leader_id',
        'team_id',
        'title',
        'platform',
        'description',
        'scheduled_at',
        'status',
        'thumbnail',
        'hashtags',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function assignedTo()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }
}