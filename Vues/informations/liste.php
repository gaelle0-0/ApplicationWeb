<?php if ($informations === []): ?>
        <p>Aucune information pour cet animal.</p>
    <?php else: ?>
        <?php foreach ($informations as $information): ?>
            <article>
                <h3><?= htmlspecialchars($information['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= nl2br(htmlspecialchars($information['contenu'], ENT_QUOTES, 'UTF-8')) ?></p>
                <p>
                    <a href="index.php?action=confirmer-suppression-information&id=<?= (int) $information['id'] ?>">
                        Supprimer cette information
                    </a>
                </p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
 
    <p>
        <a href="index.php?action=information-formulaire&id=<?= (int) $animal['idAnimal'] ?>">
            Ajouter une information
        </a>
    </p>
</section>