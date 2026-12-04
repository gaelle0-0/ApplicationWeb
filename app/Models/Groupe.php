<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Groupe extends Model
{
    protected $fillable = ['nom', 'espece'];

    public function animaux(): HasMany
    {
        return $this->hasMany(Animaux::class, 'groupe_id');
    }
}
