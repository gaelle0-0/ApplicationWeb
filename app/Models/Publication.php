<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Publication extends Model
{
    protected $fillable = ['description'];

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animaux::class, 'animal_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likeurs(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'likes')->withTimestamps();
    }

    public function commentaires(): HasMany
    {
        return $this->hasMany(CommentairePublication::class)->latest();
    }

    public function imageUrl(): string
    {
        return Storage::disk('public')->url($this->image_path);
    }
}