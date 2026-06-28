<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentMedia extends Model
{
    use HasFactory;

    protected $table = 'content_media';

    protected $fillable = [
        'content_id',
        'files_media_id',
        'role',
    ];

    public function content()
    {
        return $this->belongsTo(Content::class, 'content_id');
    }

    public function filesMedia()
    {
        return $this->belongsTo(FilesMedia::class, 'files_media_id');
    }
}
