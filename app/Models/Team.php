<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'leader_id',
        'user_id',
        'jobdesk',
        'readable_password',
    ];

    public function leader()
    {
        return $this->belongsTo(LeadersProfile::class, 'leader_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'team_id');
    }

    public function konten()
    {
        return $this->hasMany(Konten::class, 'team_id');
    }
}