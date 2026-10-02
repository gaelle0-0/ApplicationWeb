<h1>Nouveau profil animal</h1>

<?php if ($erreur !== null): ?>
    <p role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="index.php?action=ajouter_animal" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="nom">Nom</label>
    <input id="nom" name="nom"
           value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="name" required>

    <label for="espece">Espèce</label>
    <select id="espece" name="espece" required>
        <option value="">-- Choisir --</option>
        <?php foreach (['Chien', 'Chat', 'Oiseau'] as $option): ?>
            <option value="<?= $option ?>" <?= $espece === $option ? 'selected' : '' ?>><?= $option ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Créer le profil</button>
</form>

<p>Pas encore de compte ? <a href="index.php?action=inscription">S'inscrire</a></p>
