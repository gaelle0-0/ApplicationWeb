<?php

namespace App\Notifications;

use App\Models\Animaux;
use App\Models\Rencontre;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InscriptionConfirmee extends Notification
{
    use Queueable;

    public function __construct(
        private Animaux $animal,
        private Rencontre $rencontre,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
        'message' => "{$this->animal->nom} est inscrit à « {$this->rencontre->titre} » le "
            . $this->rencontre->date->format('d/m/Y') . '.',
        'rencontre_id' => $this->rencontre->id,
        'animal_id' => $this->animal->id,
    ];
    }
}