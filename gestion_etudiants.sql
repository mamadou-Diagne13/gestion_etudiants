-- Script de création de la base de données gestion_etudiants
CREATE DATABASE IF NOT EXISTS gestion_etudiants
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE gestion_etudiants;

-- Table des niveaux d'études
CREATE TABLE niveaux (
  id_niveau INT AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(10) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des filières
CREATE TABLE filieres (
  id_filiere INT AUTO_INCREMENT PRIMARY KEY,
  nom_filiere VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des étudiants (liée aux filières et aux niveaux)
CREATE TABLE etudiants (
  id_etudiant INT AUTO_INCREMENT PRIMARY KEY,
  matricule VARCHAR(20) NOT NULL UNIQUE,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  date_naissance DATE NOT NULL,
  email VARCHAR(100) NOT NULL,
  id_filiere INT NOT NULL,
  id_niveau INT NOT NULL,
  CONSTRAINT fk_etudiant_filiere FOREIGN KEY (id_filiere)
    REFERENCES filieres(id_filiere) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_etudiant_niveau FOREIGN KEY (id_niveau)
    REFERENCES niveaux(id_niveau) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Niveaux d'études demandés dans le sujet
INSERT INTO niveaux (libelle) VALUES ('L1'), ('L2'), ('L3');
