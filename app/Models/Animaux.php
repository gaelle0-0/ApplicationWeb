<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Animaux extends Model
{
    use HasFactory;

    protected $table = 'animaux';

    protected $fillable = ['user_id', 'nom', 'espece', 'image_path', 'published_at'];

    protected function casts(): array{
        return ['published_at' =>'datetime'];
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany{
        return $this->hasMany(Commentaire::class, 'animal_id');
    }

    public function groupe(): BelongsTo{
        return $this->belongsTo(Groupe::class, 'groupe_id');
    }

    public function rencontres(): BelongsToMany
    {
        return $this->belongsToMany(Rencontre::class, 'animal_rencontre', 'animal_id', 'rencontre_id')
            ->withTimestamps();
    }

    //les publication
    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class, 'animal_id')->latest();
    }
}
