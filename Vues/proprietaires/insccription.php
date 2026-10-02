<h1>Inscription</h1>

<?php if ($erreur !== null): ?>
    <p role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="index.php?action=inscrire" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="nom">Nom</label>
    <input id="nom" name="nom"
           value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="name" required>
           
    <label for="identifiant">Identifiant</label>
    <input id="identifiant" name="identifiant"
           value="<?= htmlspecialchars($identifiant, ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="username" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input id="mot_de_passe" name="mot_de_passe" type="password"
           autocomplete="current-password" required>

    <label for="confirmation">Confirmer le mot de passe</label>
    <input id="confirmation" name="confirmation" type="password"
           autocomplete="new-password" required>

    <button type="submit">S'inscrire</button>
</form>

<p>Déjà un compte ? <a href="index.php?action=connexion">Se connecter</a></p>