<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NicheAccount extends Model
{
    use HasFactory;

    protected $table = 'niche_account';
    
    protected $fillable = [
        'nama',
        'deskripsi',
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
}