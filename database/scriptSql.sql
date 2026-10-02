-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema bdReseauAnimaux
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema bdReseauAnimaux
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `bdReseauAnimaux` DEFAULT CHARACTER SET utf8 ;
USE `bdReseauAnimaux` ;

-- -----------------------------------------------------
-- Table `bdReseauAnimaux`.`Groupe`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bdReseauAnimaux`.`Groupe` (
  `idGroupe` INT NOT NULL,
  `Espece` VARCHAR(45) NULL,
  `nom` VARCHAR(45) NULL,
  PRIMARY KEY (`idGroupe`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bdReseauAnimaux`.`Propriétaire`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bdReseauAnimaux`.`Propriétaire` (
  `idPropriétaire` INT NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(45) NULL,
  `identifiant` VARCHAR(150) NOT NULL UNIQUE,
  `mot_de_passe` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`idPropriétaire`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bdReseauAnimaux`.`Animal`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bdReseauAnimaux`.`Animal` (
  `idAnimal` INT NOT NULL,
  `Nom` VARCHAR(45) NULL,
  `Espece` VARCHAR(45) NULL,
  `Groupe_idGroupe` INT NOT NULL,
  `Propriétaire_idPropriétaire` INT NOT NULL,
  PRIMARY KEY (`idAnimal`, `Groupe_idGroupe`, `Propriétaire_idPropriétaire`),
  INDEX `fk_Animal_Groupe1_idx` (`Groupe_idGroupe` ASC) VISIBLE,
  INDEX `fk_Animal_Propriétaire1_idx` (`Propriétaire_idPropriétaire` ASC) VISIBLE,
  CONSTRAINT `fk_Animal_Groupe1`
    FOREIGN KEY (`Groupe_idGroupe`)
    REFERENCES `bdReseauAnimaux`.`Groupe` (`idGroupe`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Animal_Propriétaire1`
    FOREIGN KEY (`Propriétaire_idPropriétaire`)
    REFERENCES `bdReseauAnimaux`.`Propriétaire` (`idPropriétaire`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bdReseauAnimaux`.`Rencontre`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bdReseauAnimaux`.`Rencontre` (
  `idRencontre` INT NOT NULL,
  `date` VARCHAR(45) NULL,
  `lieu` VARCHAR(45) NULL,
  PRIMARY KEY (`idRencontre`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bdReseauAnimaux`.`Commentaire`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bdReseauAnimaux`.`Commentaire` (
  `idCommentaire` INT NOT NULL,
  `Commentaire` VARCHAR(45) NULL,
  `Propriétaire_idPropriétaire` INT NOT NULL,
  PRIMARY KEY (`idCommentaire`, `Propriétaire_idPropriétaire`),
  INDEX `fk_Commentaire_Propriétaire1_idx` (`Propriétaire_idPropriétaire` ASC) VISIBLE,
  CONSTRAINT `fk_Commentaire_Propriétaire1`
    FOREIGN KEY (`Propriétaire_idPropriétaire`)
    REFERENCES `bdReseauAnimaux`.`Propriétaire` (`idPropriétaire`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bdReseauAnimaux`.`Animal_has_Rencontre`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bdReseauAnimaux`.`Animal_has_Rencontre` (
  `Animal_idAnimal` INT NOT NULL,
  `Animal_Groupe_idGroupe` INT NOT NULL,
  `Animal_Propriétaire_idPropriétaire` INT NOT NULL,
  `Rencontre_idRencontre` INT NOT NULL,
  PRIMARY KEY (`Animal_idAnimal`, `Animal_Groupe_idGroupe`, `Animal_Propriétaire_idPropriétaire`, `Rencontre_idRencontre`),
  INDEX `fk_Animal_has_Rencontre_Rencontre1_idx` (`Rencontre_idRencontre` ASC) VISIBLE,
  INDEX `fk_Animal_has_Rencontre_Animal1_idx` (`Animal_idAnimal` ASC, `Animal_Groupe_idGroupe` ASC, `Animal_Propriétaire_idPropriétaire` ASC) VISIBLE,
  CONSTRAINT `fk_Animal_has_Rencontre_Animal1`
    FOREIGN KEY (`Animal_idAnimal` , `Animal_Groupe_idGroupe` , `Animal_Propriétaire_idPropriétaire`)
    REFERENCES `bdReseauAnimaux`.`Animal` (`idAnimal` , `Groupe_idGroupe` , `Propriétaire_idPropriétaire`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Animal_has_Rencontre_Rencontre1`
    FOREIGN KEY (`Rencontre_idRencontre`)
    REFERENCES `bdReseauAnimaux`.`Rencontre` (`idRencontre`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

-- -----------------------------------------------------
-- Table `bdReseauAnimaux`.`Information`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bdReseauAnimaux`.`informations` (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    animal_id INT NOT NULL,
    titre VARCHAR(50) NOT NULL,
    contenu TEXT NOT NULL,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_informations_animal
        FOREIGN KEY (animal_id) REFERENCES `bdReseauAnimaux`.`Animal` (`idAnimal`)
        ON DELETE CASCADE
) ENGINE=InnoDB;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
