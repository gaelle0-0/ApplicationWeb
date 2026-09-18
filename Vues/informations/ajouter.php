<?php ob_start(); ?>

<?php $premierChampErreur = array_key_first($erreurs); ?>

<h1>Ajouter une information</h1>
<p>Animal : <?= htmlspecialchars($animal['Nom'], ENT_QUOTES, 'UTF-8') ?></p>

<?php if ($erreurs !== []): ?>
    <div id="resume-erreurs" role="alert">
        <h2>Le formulaire contient des erreurs</h2>
        <ul>
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="index.php?action=information-ajouter" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="animal_id" value="<?= (int) $animal['idAnimal'] ?>">

    <label for="titre">Âge et Humeur général</label>
    <input id="titre" name="titre" required maxlength="50"
           <?= isset($erreurs['titre']) ? 'aria-invalid="true" aria-describedby="erreur-titre"' : '' ?>
           <?= $premierChampErreur === 'titre' ? 'autofocus' : '' ?>
           value="<?= htmlspecialchars($valeurs['titre'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <?php if (isset($erreurs['titre'])): ?>
        <p id="erreur-titre"><?= htmlspecialchars($erreurs['titre'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="contenu">Description (Comportement)</label>
    <textarea id="contenu" name="contenu" required maxlength="1000"
              <?= isset($erreurs['contenu']) ? 'aria-invalid="true" aria-describedby="erreur-contenu"' : '' ?>
              <?= $premierChampErreur === 'contenu' ? 'autofocus' : '' ?>><?= htmlspecialchars($valeurs['contenu'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    <?php if (isset($erreurs['contenu'])): ?>
        <p id="erreur-contenu"><?= htmlspecialchars($erreurs['contenu'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <button type="submit">Ajouter</button>
    <a href="index.php?action=animal&id=<?= (int) $animal['idAnimal'] ?>">Annuler</a>
</form>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';