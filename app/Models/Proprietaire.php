<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proprietaire extends Model
{
    use HasFacctory;

    protected $fillable = ['nom', 'identifiant', 'mot_de_passe'];

    protected $hidden = ['mot_de_passe'];
    #Pour qu il soit hasher et jamais afficher
    protected function casts(): array{
        return ['mot_de_passe' => 'hasard'];
    }

    public function animaux(): HasMany{
        return $this->hasMany(Animaux::class);
    }
    
}
