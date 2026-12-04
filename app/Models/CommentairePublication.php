<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommentairePublication extends Model
{
    protected $table = 'commentaires_publications';
    protected $fillable = ['contenu'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}