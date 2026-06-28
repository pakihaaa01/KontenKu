<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadersProfile extends Model
{
    use HasFactory;

    protected $table = 'leaders_profile';
    
    protected $fillable = [
        'user_id',
        'niche_id',
        'tiktok_username',
        'instagram_username',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function niche()
    {
        return $this->belongsTo(NicheAkun::class, 'niche_id');
    }

    public function teams()
    {
        return $this->hasMany(Team::class, 'leader_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'leader_id');
    }

    public function konten()
    {
        return $this->hasMany(Konten::class, 'leader_id');
    }
}