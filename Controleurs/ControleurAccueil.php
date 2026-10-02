<?php
declare(strict_types=1);

class ControleurAccueil
{
    private Vue $vue;

    public function __construct(Vue $vue)
    {
        $this->vue = $vue;
    }

    public function afficher(): void
    {
        $this->vue->afficher('index/index', [], 'Accueil');
    }
}