<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentCategory extends Model
{
    use HasFactory;

    protected $table = 'content_category';

    protected $fillable = [
        'nama',
        'deskripsi',
        'publish',
        'total_used',
    ];

    protected $casts = [
        'publish' => 'boolean',
    ];

    public function contents()
    {
        return $this->hasMany(Content::class, 'content_category_id');
    }
}

