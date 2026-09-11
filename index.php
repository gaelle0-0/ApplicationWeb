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

    //liens vers les autres pages
    <ul>
        <li><a href="index.php">Accueil</a></li>
        <li><a href="recits.php">Récits</a></li>
        <li><a href="animaux.php">Animaux</a></li>
    </ul>  
</body>
</html>