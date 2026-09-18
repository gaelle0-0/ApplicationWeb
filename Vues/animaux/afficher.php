<?php ob_start(); ?>
 
<p><a href="index.php?action=animaux">Retour aux animaux</a></p>
 
<article>
    <h1><?= htmlspecialchars($animal['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p><strong><?= htmlspecialchars($animal['resume'], ENT_QUOTES, 'UTF-8') ?></strong></p>
    <p><?= nl2br(htmlspecialchars($animal['contenu'], ENT_QUOTES, 'UTF-8')) ?></p>
</article>
 
<?php require __DIR__ . '/../informations/liste.php'; ?>
 
<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
 