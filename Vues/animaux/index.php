<?php ob_start(); ?>

<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>

<ul>
    <li><a href="index.php">Accueil</a></li>
    <li><a href="recits.php">Récits</a></li>
    <li><a href="animaux.php">Animaux</a></li>
</ul> 
<?php if ($animaux === []): ?>
    <p>Aucun animal n'est disponible.</p>
<?php else: ?>
    <?php foreach ($animaux as $animal): ?>
        <article>
            <h2><?= htmlspecialchars($animal['Nom'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p><strong><?= htmlspecialchars($animal['Espece'], ENT_QUOTES, 'UTF-8') ?></strong></p>
            <p><?= nl2br(htmlspecialchars($animal['Groupe_idGroupe'], ENT_QUOTES, 'UTF-8')) ?></p>
            <small>
                Propriétaire
                <?= htmlspecialchars($animal['Propriétaire_idPropriétaire'], ENT_QUOTES, 'UTF-8') ?>
            </small>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php
$contenu = ob_get_clean();
require __DIR__ . '\..\\gabarit.php';
