<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="css/style.css">
    <?php $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/'; ?>
    <base href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>">

</head>
<body>
    <nav>
    <ul>
        <li class="<?= ($pageActive ?? '') === 'accueil' ? 'active' : '' ?>"><a href="index.php?action=accueil">Accueil</a></li>
        <li class="<?= ($pageActive ?? '') === 'recits' ? 'active' : '' ?>"><a href="index.php?action=recits">Récits</a></li>
        <li class="<?= ($pageActive ?? '') === 'animaux' ? 'active' : '' ?>"><a href="index.php?action=animaux">Animaux</a></li>
    </ul>
</nav>
    <main>
        <?= $contenu ?>
    </main>
</body>
</html>
