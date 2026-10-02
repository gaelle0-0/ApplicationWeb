<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>

<p>Bienvenue, <strong><?= htmlspecialchars($utilisateur['nom'], ENT_QUOTES, 'UTF-8') ?></strong> !</p>

<h2>Mes animaux</h2>

<?php if (empty($animaux)): ?>
    <p>Vous n'avez aucun animal pour le moment.</p>
<?php else: ?>
    <div class="cartes">
        <?php foreach ($animaux as $animal): ?>
            <a class="animal" href="index.php?action=animal&id=<?= (int) $animal['idAnimal'] ?>">
                <h3><?= htmlspecialchars($animal['Nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($animal['Espece'], ENT_QUOTES, 'UTF-8') ?></p>
            </a>
        <?php endforeach; ?>
    </div>
    <div>
        <a class="bouton-supprimer-animal" >Supprimer un profil animal (Pas encore fait)</a>
    </div>
<?php endif; ?>
<div>
    <a class="bouton-ajouter-animal" href="index.php?action=animal-formulaire">Ajouter un profil animal</a>
</div>