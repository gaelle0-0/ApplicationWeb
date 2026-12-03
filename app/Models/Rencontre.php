<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Rencontre extends Model
{
    protected $fillable = ['titre', 'date', 'lieu', 'description', 'places'];

    protected $casts = [
        'date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function animaux(): BelongsToMany
    {
        return $this->belongsToMany(Animaux::class, 'animal_rencontre', 'rencontre_id', 'animal_id')
            ->withTimestamps();
    }
}
