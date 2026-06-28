<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NicheAkun extends Model
{
    use HasFactory;

    protected $table = 'niche_account';
    
    protected $fillable = [
        'name',
        'description',
        'publish',
        'total_used',
    ];

    protected $casts = [
        'publish' => 'boolean',
    ];

    public function leaders()
    {
        return $this->hasMany(LeadersProfile::class, 'niche_id');
    }

    public function contents()
    {
        return $this->hasManyThrough(Content::class, LeadersProfile::class, 'niche_id', 'leader_id', 'id', 'id');
    }

    public function konten()
    {
        return $this->hasManyThrough(Content::class, LeadersProfile::class, 'niche_id', 'leader_id', 'id', 'id');
    }
}