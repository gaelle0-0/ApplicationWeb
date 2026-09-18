<?php ob_start(); ?>

<h1>Confirmer la suppression</h1>

<p>
    Voulez-vous supprimer cette information de
    <strong><?= htmlspecialchars($animal['Nom'], ENT_QUOTES, 'UTF-8') ?></strong>?
</p>

<blockquote>
    <?= nl2br(htmlspecialchars($information['contenu'], ENT_QUOTES, 'UTF-8')) ?>
</blockquote>

<form action="index.php?action=supprimer-information" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="id" value="<?= (int) $information['id'] ?>">
    <button type="submit">Confirmer la suppression</button>
    <a href="index.php?action=animal&id=<?= (int) $animal['idAnimal'] ?>">
        Annuler
    </a>
</form>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';