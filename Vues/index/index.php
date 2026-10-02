<?php
$auteur = 'Gaëlle Juteau';
?>
<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>

<p>Bonjour <?= htmlspecialchars($auteur, ENT_QUOTES, 'UTF-8') ?> !</p>
<p>Je veux faire un réseau social consacré aux animaux de compagnie pour
    permettre aux propriétaires d'animaux de voir du contenu d'animaux et
    d'organiser des rencontres entre animaux pour les faire socialiser.</p>
<p>Version de PHP : <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?></p>