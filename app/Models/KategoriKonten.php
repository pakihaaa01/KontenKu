<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriKonten extends Model
{
    use HasFactory;

    protected $table = 'kategori_konten';
    
    protected $fillable = [
        'nama',
        'deskripsi',
        'publish',
        'total_used',
    ];

    protected $casts = [
        'publish' => 'boolean',
    ];

    public function konten()
    {
        return $this->hasMany(Konten::class, 'kategori_id');
    }
}