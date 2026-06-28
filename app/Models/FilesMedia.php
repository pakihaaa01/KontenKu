<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilesMedia extends Model
{
    use HasFactory;

    protected $table = 'files_media';

    protected $fillable = [
        'hash',
        'path',
        'type',
        'mime_type',
        'size',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    // Helper to get public url
    public function url()
    {
        return \Storage::disk('public')->url($this->path);
    }
}
