<?php
$action = $_GET['action'] ?? 'accueil';

$pagesParAction = [
    'accueil'                           => 'accueil',
    'recits'                            => 'recits',
    'animaux'                           => 'animaux',
    'animal'                            => 'animaux',
    'information-formulaire'            => 'animaux',
    'information-ajouter'               => 'animaux',
    'information-confirmer-suppression' => 'animaux',
    'information-supprimer'             => 'animaux',
    'proprietaires'                     => 'proprietaires',
    'connexion'                         => 'connexion',
    'authentification'                  => 'connexion',
    'deconnexion'                       => 'connexion',
    'inscription'                       => 'connexion',
    'inscrire'                          => 'connexion',
];

$pageActive = $pageActive ?? ($pagesParAction[$action] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></title>
    <?php $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/'; ?>
    <base href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <nav>
        <ul>
            <li class="<?= $pageActive === 'accueil' ? 'active' : '' ?>"><a href="index.php?action=accueil">Accueil</a></li>
            <li class="<?= $pageActive === 'recits' ? 'active' : '' ?>"><a href="index.php?action=recits">Récits</a></li>
            <li class="<?= $pageActive === 'animaux' ? 'active' : '' ?>"><a href="index.php?action=animaux">Animaux</a></li>
            <?php if ($utilisateurCourant !== null): ?>
                <li class="<?= $pageActive === 'proprietaires' ? 'active' : '' ?>"><a href="index.php?action=proprietaires">Compte</a></li>
            <?php endif; ?>
        </ul>
        <?php if ($utilisateurCourant !== null): ?>
            <span><?= htmlspecialchars($utilisateurCourant['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            <form action="index.php?action=deconnexion" method="post">
                <input type="hidden" name="jeton_csrf"
                    value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Se déconnecter</button>
            </form>
        <?php else: ?>
            <a href="index.php?action=connexion"
            class="<?= $pageActive === 'connexion' ? 'active' : '' ?>">Connexion</a>
        <?php endif; ?>
    </nav>
    <main>
        <?= $contenu ?>
    </main>
</body>
</html>