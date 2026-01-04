<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Album extends Model
{
    protected $fillable = [
        'name',
        'judul',
        'foto'
    ];

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::url($this->foto) : null;
    }

    public function getMediaCountAttribute(): int
    {
        return $this->media()->count();
    }
}