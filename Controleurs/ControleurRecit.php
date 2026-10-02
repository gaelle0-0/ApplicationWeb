<?php
declare(strict_types=1);

class ControleurRecit{
     private $vue;
     public function __construct(Vue $vue){
        $this->vue = $vue;
     }
    public function Afficher(){
        $this->vue->afficherRecits('recits/index',[
            'pageActive' => 'recits',
        ], 'Récits');
    }
}

