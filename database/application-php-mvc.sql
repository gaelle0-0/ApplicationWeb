USE `bdReseauAnimaux`;

-- -----------------------------------------------------
-- Groupe
-- -----------------------------------------------------
INSERT INTO `bdReseauAnimaux`.`Groupe` (`idGroupe`, `Espece`, `nom`) VALUES
(1, 'Chien', 'Groupe Chiens'),
(2, 'Chat', 'Groupe Chats'),
(3, 'Oiseau', 'Groupe Oiseaux');

-- -----------------------------------------------------
-- Propriétaire
-- -----------------------------------------------------
INSERT INTO `bdReseauAnimaux`.`Propriétaire` (`idPropriétaire`, `nom`, `identifiant`, `mot_de_passe`) VALUES
(1, 'Tremblay', 'tremblay', '$2y$10$UFcAG0wByOPlVyAEJRDqYeKBOoFuakUix0qOvx4EXAI4mlDhGXlka'),
(2, 'Gagnon',   'gagnon',   '$2y$10$XE6/ClVZGfvEfWQZZ3POOOl6U3pwEx4M8XPkfro5puR5bt352yrk2'),
(3, 'Lavoie',   'lavoie',   '$2y$10$LPoUOgq2ufmXaoY5xQ9w8On7HfKov1u4gziFBBFIhU416XawqhXHS');
-- -----------------------------------------------------
-- Animal
-- -----------------------------------------------------
INSERT INTO `bdReseauAnimaux`.`Animal` (`idAnimal`, `Nom`, `Espece`, `Groupe_idGroupe`, `Propriétaire_idPropriétaire`) VALUES
(1, 'Rex', 'Chien', 1, 1),
(2, 'Minou', 'Chat', 2, 1),
(3, 'Coco', 'Oiseau', 3, 2),
(4, 'Bella', 'Chien', 1, 2),
(5, 'Whiskers', 'Chat', 2, 3),
(6, 'Max', 'Chien', 1, 3),
(7, 'Luna', 'Chat', 2, 2),
(8, 'Kiwi', 'Oiseau', 3, 1),
(9, 'Buddy', 'Chien', 1, 1),
(10, 'Simba', 'Chat', 2, 3);

-- -----------------------------------------------------
-- Rencontre
-- -----------------------------------------------------
INSERT INTO `bdReseauAnimaux`.`Rencontre` (`idRencontre`, `date`, `lieu`) VALUES
(1, '2026-08-01', 'Parc canin Terrebonne'),
(2, '2026-08-15', 'Parc Mascouche'),
(3, '2026-09-01', 'Parc des Prairies');

-- -----------------------------------------------------
-- Commentaire
-- -----------------------------------------------------
INSERT INTO `bdReseauAnimaux`.`Commentaire` (`idCommentaire`, `Commentaire`, `Propriétaire_idPropriétaire`) VALUES
(1, 'Rex est très sociable avec les autres chiens!', 1),
(2, 'Minou est plutôt timide en groupe.', 1),
(3, 'Coco adore les rencontres en plein air.', 2);

-- -----------------------------------------------------
-- Animal_has_Rencontre
-- -----------------------------------------------------
INSERT INTO `bdReseauAnimaux`.`Animal_has_Rencontre` (`Animal_idAnimal`, `Animal_Groupe_idGroupe`, `Animal_Propriétaire_idPropriétaire`, `Rencontre_idRencontre`) VALUES
(1, 1, 1, 1),
(2, 2, 1, 1),
(4, 1, 2, 2),
(3, 3, 2, 2),
(5, 2, 3, 3);

-- -----------------------------------------------------
-- Informations
-- -----------------------------------------------------
INSERT INTO informations (animal_id, titre, contenu, date_ajout) VALUES
    (1, 'Âge', '3 ans', '2026-09-01 10:00:00'),
    (1, 'Comportement', 'Très sociable, s''entend bien avec les enfants.', '2026-09-01 10:05:00'),
    (2, 'Âge', '7 ans', '2026-09-02 09:00:00');
 