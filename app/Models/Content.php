<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Content extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "content";

    protected $fillable = [
        'uuid',
        'leader_id',
        'team_id',
        'content_category_id',
        'platform',
        'title',
        'short_description',
        'description',
        'hashtags',
        'content_ideas',
        'thumbnail',
        'task_id',
        'publish',
        'ai_generated',
        'status',
        'estimated_duration_sec',
    ];

    protected $casts = [
        'hashtags' => 'array',
        'ai_generated' => 'boolean',
    ];

    public function leader()
    {
        return $this->belongsTo(LeadersProfile::class, 'leader_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function contentCategory()
    {
        return $this->belongsTo(ContentCategory::class, 'content_category_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'content_id');
    }

    public function contentMedia()
    {
        return $this->hasMany(ContentMedia::class, 'content_id');
    }

    public function kontenTasks()
    {
        return $this->hasMany(KontenTask::class, 'content_id');
    }

    public function contentImages()
    {
        return $this->hasMany(ContentImage::class, 'content_id');
    }

    public function mediaFiles()
    {
        return $this->belongsToMany(MediaFile::class, 'konten_media', 'content_id', 'media_file_id')
                    ->withPivot('role')
                    ->withTimestamps();
    }
}