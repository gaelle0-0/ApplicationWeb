<?php ob_start(); ?>
<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>

<?php
$nomProjet = 'Nom provisoire';
$auteur = 'Gaëlle Juteau';
$versionPhp = PHP_VERSION;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($nomProjet) ?></title>
    <p>Version de PHP : <?= htmlspecialchars($versionPhp) ?></p>
</head>
<body>
    
    <h1><?= htmlspecialchars($nomProjet) ?></h1>
    <p>Bonjour <?= htmlspecialchars($auteur) ?>!</p>
    <p>Je veux faire un réseau social consacré aux animaux de compagnie pour 
        permettre au propriétaire d'animaux de voir du contenu d'animaux et 
        d'organisé des rencontre entre animaux pour les faire socialisés entre eux</p>
 
</body>
</html>