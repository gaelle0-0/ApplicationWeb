
<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>

<?php if ($animaux === []): ?>
    <p>Aucun animal n'est disponible.</p>
<?php else: ?>
    <?php foreach ($animaux as $animal): ?>
        <article class="animal">
        <h2 class="animal-name">
            <a href="animal/<?= (int) $animal['idAnimal'] ?>">
                <?= htmlspecialchars($animal['Nom'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        </h2>               
        <p><strong><?= htmlspecialchars($animal['Espece'], ENT_QUOTES, 'UTF-8') ?></strong></p>
            <small>
                Propriétaire
                <?= htmlspecialchars($animal['Propriétaire_idPropriétaire'], ENT_QUOTES, 'UTF-8') ?>
            </small>
        </article>
    <?php endforeach; ?>
<?php endif; ?>


