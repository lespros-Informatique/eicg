-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 06 juil. 2026 à 23:21
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `db_eicg`
--

-- --------------------------------------------------------

--
-- Structure de la table `accessoires`
--

DROP TABLE IF EXISTS `accessoires`;
CREATE TABLE IF NOT EXISTS `accessoires` (
  `id_accessoire` int NOT NULL AUTO_INCREMENT,
  `code_accessoire` varchar(50) NOT NULL,
  `libelle_accessoire` varchar(255) NOT NULL,
  `statut_accessoire` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at_accessoire` timestamp NOT NULL,
  `etablissement_code` varchar(50) DEFAULT NULL,
  `user_code` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_accessoire`),
  UNIQUE KEY `code_accessoire` (`code_accessoire`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `accessoire_inscription`
--

DROP TABLE IF EXISTS `accessoire_inscription`;
CREATE TABLE IF NOT EXISTS `accessoire_inscription` (
  `id_accessoire_inscription` int NOT NULL AUTO_INCREMENT,
  `code_accessoire_inscription` varchar(50) NOT NULL,
  `inscription_code` varchar(50) NOT NULL,
  `accessoire_code` varchar(50) NOT NULL,
  `annee_code` varchar(50) NOT NULL,
  `statut_accessoire_inscription` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at_accessoire_inscription` timestamp NOT NULL,
  `etablissement_code` varchar(50) DEFAULT NULL,
  `user_code` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_accessoire_inscription`),
  UNIQUE KEY `code_accessoire_inscription` (`code_accessoire_inscription`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `annees`
--

DROP TABLE IF EXISTS `annees`;
CREATE TABLE IF NOT EXISTS `annees` (
  `id_annee` int NOT NULL AUTO_INCREMENT,
  `libelle_annee` varchar(50) NOT NULL,
  `date_debut_annee` date NOT NULL,
  `date_fin_annee` date NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `created_at_annee` datetime NOT NULL,
  `updated_at_annee` datetime DEFAULT NULL,
  `statut_annee` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `user_code` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_annee`),
  UNIQUE KEY `uq_annee_libelle` (`libelle_annee`,`etablissement_code`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `annees`
--

INSERT INTO `annees` (`id_annee`, `libelle_annee`, `date_debut_annee`, `date_fin_annee`, `etablissement_code`, `created_at_annee`, `updated_at_annee`, `statut_annee`, `user_code`) VALUES
(1, '2026-2027', '2026-09-01', '2027-07-31', 'EICG001', '2026-06-30 19:47:47', NULL, 'actif', 'USR001');

-- --------------------------------------------------------

--
-- Structure de la table `classes`
--

DROP TABLE IF EXISTS `classes`;
CREATE TABLE IF NOT EXISTS `classes` (
  `id_classe` int NOT NULL AUTO_INCREMENT,
  `code_classe` varchar(50) NOT NULL,
  `libelle_classe` varchar(150) NOT NULL,
  `capacite_max_classe` int DEFAULT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `niveau_code` varchar(50) NOT NULL,
  `filiere_code` varchar(50) NOT NULL,
  `annee_code` varchar(50) NOT NULL,
  `statut_classe` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at_classe` datetime NOT NULL,
  `updated_at_classe` datetime DEFAULT NULL,
  `user_code` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_classe`),
  UNIQUE KEY `code_classe` (`code_classe`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `classes`
--

INSERT INTO `classes` (`id_classe`, `code_classe`, `libelle_classe`, `capacite_max_classe`, `etablissement_code`, `niveau_code`, `filiere_code`, `annee_code`, `statut_classe`, `created_at_classe`, `updated_at_classe`, `user_code`) VALUES
(1, 'CLS001', 'L1 INFO A', 60, 'EICG001', 'NIV001', 'FIL001', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(2, 'CLS002', 'L1 INFO B', 60, 'EICG001', 'NIV001', 'FIL001', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(3, 'CLS003', 'L2 INFO A', 55, 'EICG001', 'NIV002', 'FIL001', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(4, 'CLS004', 'L3 INFO A', 50, 'EICG001', 'NIV003', 'FIL001', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(5, 'CLS005', 'L1 GESCOM A', 60, 'EICG001', 'NIV001', 'FIL002', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(6, 'CLS006', 'L2 GESCOM A', 55, 'EICG001', 'NIV002', 'FIL002', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(7, 'CLS007', 'M1 FINANCE A', 45, 'EICG001', 'NIV004', 'FIL003', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(8, 'CLS008', 'M2 FINANCE A', 40, 'EICG001', 'NIV005', 'FIL003', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(9, 'CLS009', 'M1 RH A', 45, 'EICG001', 'NIV004', 'FIL004', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(10, 'CLS010', 'M2 RH A', 40, 'EICG001', 'NIV005', 'FIL004', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(11, 'CLS011', 'L1 INFO C', 60, 'EICG001', 'NIV001', 'FIL001', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001'),
(12, 'CLS012', 'L1 GESCOM B', 60, 'EICG001', 'NIV001', 'FIL002', '2026-2027', 'actif', '2026-06-30 23:07:15', NULL, 'USR001');

-- --------------------------------------------------------

--
-- Structure de la table `cycles`
--

DROP TABLE IF EXISTS `cycles`;
CREATE TABLE IF NOT EXISTS `cycles` (
  `id_cycle` int NOT NULL AUTO_INCREMENT,
  `code_cycle` varchar(50) NOT NULL,
  `libelle_cycle` varchar(100) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `created_at_cycle` datetime NOT NULL,
  `updated_at_cycle` datetime DEFAULT NULL,
  `statut_cycle` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `user_code` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_cycle`),
  UNIQUE KEY `code_cycle` (`code_cycle`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `cycles`
--

INSERT INTO `cycles` (`id_cycle`, `code_cycle`, `libelle_cycle`, `etablissement_code`, `created_at_cycle`, `updated_at_cycle`, `statut_cycle`, `user_code`) VALUES
(1, 'CYC001', 'Licence', 'EICG001', '2026-06-30 19:47:25', NULL, 'actif', 'USR001'),
(2, 'CYC002', 'Master', 'EICG001', '2026-06-30 19:47:25', NULL, 'actif', 'USR001');

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

DROP TABLE IF EXISTS `documents`;
CREATE TABLE IF NOT EXISTS `documents` (
  `id_document` int NOT NULL AUTO_INCREMENT,
  `libelle_document` varchar(100) NOT NULL,
  `lien_document` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `filiere_code` varchar(50) NOT NULL,
  `annee_code` varchar(50) NOT NULL,
  `niveaux_code` varchar(50) NOT NULL,
  `etablisement_code` varchar(100) NOT NULL,
  `statut_document` enum('actif','innactif','','') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'actif',
  PRIMARY KEY (`id_document`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `dossier_etudiant`
--

DROP TABLE IF EXISTS `dossier_etudiant`;
CREATE TABLE IF NOT EXISTS `dossier_etudiant` (
  `id_dossier_etudiant` int NOT NULL AUTO_INCREMENT,
  `code_dossier_etudiant` varchar(50) NOT NULL,
  `etudiant_code` varchar(50) NOT NULL,
  `libelle_dossier` varchar(255) NOT NULL,
  `annee_code` varchar(50) NOT NULL,
  `created_at_dossier_etudiant` datetime NOT NULL,
  `updated_at_dossier_etudiant` datetime DEFAULT NULL,
  `user_code` varchar(50) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  PRIMARY KEY (`id_dossier_etudiant`),
  UNIQUE KEY `code_dossier_etudiant` (`code_dossier_etudiant`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `emplois_temps`
--

DROP TABLE IF EXISTS `emplois_temps`;
CREATE TABLE IF NOT EXISTS `emplois_temps` (
  `id_emploi` int NOT NULL AUTO_INCREMENT,
  `code_emploi` varchar(50) NOT NULL,
  `classe_code` varchar(50) NOT NULL,
  `matiere_code` varchar(50) NOT NULL,
  `enseignant_code` varchar(50) NOT NULL,
  `salle_code` varchar(50) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `annee_code` varchar(50) NOT NULL,
  `user_code` varchar(50) NOT NULL,
  `jour` enum('lundi','mardi','mercredi','jeudi','vendredi','samedi','dimanche') NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `created_at_emploi` datetime DEFAULT NULL,
  `updated_at_emploi` datetime DEFAULT NULL,
  `statut_emploi` enum('actif','inactif') DEFAULT 'actif',
  PRIMARY KEY (`id_emploi`)
) ENGINE=MyISAM AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `emplois_temps`
--

INSERT INTO `emplois_temps` (`id_emploi`, `code_emploi`, `classe_code`, `matiere_code`, `enseignant_code`, `salle_code`, `etablissement_code`, `annee_code`, `user_code`, `jour`, `heure_debut`, `heure_fin`, `created_at_emploi`, `updated_at_emploi`, `statut_emploi`) VALUES
(1, 'EMP001', 'CLS001', 'MAT001', 'ENS001', 'SAL006', 'EICG001', '2026-2027', 'USR001', 'lundi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(2, 'EMP002', 'CLS001', 'MAT004', 'ENS002', 'SAL006', 'EICG001', '2026-2027', 'USR001', 'mercredi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(3, 'EMP003', 'CLS001', 'MAT007', 'ENS004', 'SAL001', 'EICG001', '2026-2027', 'USR001', 'vendredi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(4, 'EMP004', 'CLS002', 'MAT002', 'ENS001', 'SAL006', 'EICG001', '2026-2027', 'USR001', 'lundi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(5, 'EMP005', 'CLS002', 'MAT003', 'ENS002', 'SAL002', 'EICG001', '2026-2027', 'USR001', 'jeudi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(6, 'EMP006', 'CLS002', 'MAT005', 'ENS003', 'SAL006', 'EICG001', '2026-2027', 'USR001', 'vendredi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(7, 'EMP007', 'CLS003', 'MAT006', 'ENS003', 'SAL006', 'EICG001', '2026-2027', 'USR001', 'lundi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(8, 'EMP008', 'CLS003', 'MAT004', 'ENS002', 'SAL006', 'EICG001', '2026-2027', 'USR001', 'mardi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(9, 'EMP009', 'CLS003', 'MAT007', 'ENS004', 'SAL003', 'EICG001', '2026-2027', 'USR001', 'jeudi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(10, 'EMP010', 'CLS004', 'MAT005', 'ENS003', 'SAL006', 'EICG001', '2026-2027', 'USR001', 'mardi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(11, 'EMP011', 'CLS004', 'MAT003', 'ENS002', 'SAL006', 'EICG001', '2026-2027', 'USR001', 'mercredi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(12, 'EMP012', 'CLS004', 'MAT001', 'ENS001', 'SAL006', 'EICG001', '2026-2027', 'USR001', 'vendredi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(13, 'EMP013', 'CLS005', 'MAT008', 'ENS005', 'SAL004', 'EICG001', '2026-2027', 'USR001', 'lundi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(14, 'EMP014', 'CLS005', 'MAT009', 'ENS006', 'SAL004', 'EICG001', '2026-2027', 'USR001', 'mardi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(15, 'EMP015', 'CLS005', 'MAT010', 'ENS006', 'SAL004', 'EICG001', '2026-2027', 'USR001', 'jeudi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(16, 'EMP016', 'CLS006', 'MAT008', 'ENS005', 'SAL005', 'EICG001', '2026-2027', 'USR001', 'lundi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(17, 'EMP017', 'CLS006', 'MAT010', 'ENS006', 'SAL005', 'EICG001', '2026-2027', 'USR001', 'mercredi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(18, 'EMP018', 'CLS006', 'MAT013', 'ENS009', 'SAL005', 'EICG001', '2026-2027', 'USR001', 'vendredi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(19, 'EMP019', 'CLS007', 'MAT011', 'ENS007', 'SAL007', 'EICG001', '2026-2027', 'USR001', 'lundi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(20, 'EMP020', 'CLS007', 'MAT015', 'ENS010', 'SAL007', 'EICG001', '2026-2027', 'USR001', 'mercredi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(21, 'EMP021', 'CLS007', 'MAT014', 'ENS010', 'SAL007', 'EICG001', '2026-2027', 'USR001', 'jeudi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(22, 'EMP022', 'CLS008', 'MAT011', 'ENS007', 'SAL007', 'EICG001', '2026-2027', 'USR001', 'mardi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(23, 'EMP023', 'CLS008', 'MAT013', 'ENS009', 'SAL007', 'EICG001', '2026-2027', 'USR001', 'jeudi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(24, 'EMP024', 'CLS008', 'MAT015', 'ENS010', 'SAL007', 'EICG001', '2026-2027', 'USR001', 'vendredi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(25, 'EMP025', 'CLS009', 'MAT012', 'ENS008', 'SAL008', 'EICG001', '2026-2027', 'USR001', 'lundi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(26, 'EMP026', 'CLS009', 'MAT013', 'ENS009', 'SAL008', 'EICG001', '2026-2027', 'USR001', 'mardi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(27, 'EMP027', 'CLS009', 'MAT014', 'ENS010', 'SAL008', 'EICG001', '2026-2027', 'USR001', 'vendredi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(28, 'EMP028', 'CLS010', 'MAT012', 'ENS008', 'SAL008', 'EICG001', '2026-2027', 'USR001', 'lundi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(29, 'EMP029', 'CLS010', 'MAT015', 'ENS010', 'SAL008', 'EICG001', '2026-2027', 'USR001', 'mercredi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(30, 'EMP030', 'CLS010', 'MAT013', 'ENS009', 'SAL008', 'EICG001', '2026-2027', 'USR001', 'jeudi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(31, 'EMP031', 'CLS011', 'MAT001', 'ENS001', 'SAL003', 'EICG001', '2026-2027', 'USR001', 'mardi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(32, 'EMP032', 'CLS011', 'MAT004', 'ENS002', 'SAL003', 'EICG001', '2026-2027', 'USR001', 'mercredi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(33, 'EMP033', 'CLS011', 'MAT007', 'ENS004', 'SAL003', 'EICG001', '2026-2027', 'USR001', 'vendredi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(34, 'EMP034', 'CLS012', 'MAT008', 'ENS005', 'SAL005', 'EICG001', '2026-2027', 'USR001', 'mardi', '10:00:00', '12:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(35, 'EMP035', 'CLS012', 'MAT009', 'ENS006', 'SAL005', 'EICG001', '2026-2027', 'USR001', 'jeudi', '08:00:00', '10:00:00', '2026-07-03 00:39:01', NULL, 'actif'),
(36, 'EMP036', 'CLS012', 'MAT010', 'ENS006', 'SAL005', 'EICG001', '2026-2027', 'USR001', 'vendredi', '13:00:00', '15:00:00', '2026-07-03 00:39:01', NULL, 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `enseignants`
--

DROP TABLE IF EXISTS `enseignants`;
CREATE TABLE IF NOT EXISTS `enseignants` (
  `id_enseignant` int NOT NULL AUTO_INCREMENT,
  `code_enseignant` varchar(50) NOT NULL,
  `matricule` varchar(50) NOT NULL,
  `nom_enseignant` varchar(200) NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `lieu_naissance` varchar(255) DEFAULT NULL,
  `sexe` varchar(50) DEFAULT NULL,
  `telephone` varchar(30) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `photo_enseignant` varchar(100) DEFAULT NULL,
  `statut_enseignant` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `password_enseignant` varchar(255) DEFAULT NULL,
  `created_at_enseignant` datetime NOT NULL,
  `updated_at_enseignant` datetime DEFAULT NULL,
  `user_code` varchar(50) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  PRIMARY KEY (`id_enseignant`),
  UNIQUE KEY `code_enseignant` (`code_enseignant`),
  UNIQUE KEY `matricule` (`matricule`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `enseignants`
--

INSERT INTO `enseignants` (`id_enseignant`, `code_enseignant`, `matricule`, `nom_enseignant`, `date_naissance`, `lieu_naissance`, `sexe`, `telephone`, `email`, `photo_enseignant`, `statut_enseignant`, `password_enseignant`, `created_at_enseignant`, `updated_at_enseignant`, `user_code`, `etablissement_code`) VALUES
(1, 'ENS001', 'ENS2026001', 'KOUASSI Jean', '1984-02-15', 'Abidjan', 'Masculin', '0700000001', 'jean@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001'),
(2, 'ENS002', 'ENS2026002', 'TRAORE Aminata', '1988-07-10', 'Bouaké', 'Féminin', '0700000002', 'aminata@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001'),
(3, 'ENS003', 'ENS2026003', 'YAO Michel', '1982-05-01', 'Yamoussoukro', 'Masculin', '0700000003', 'michel@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001'),
(4, 'ENS004', 'ENS2026004', 'KONE Ibrahim', '1981-11-14', 'Korhogo', 'Masculin', '0700000004', 'ibrahim@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001'),
(5, 'ENS005', 'ENS2026005', 'NGUESSAN Brigitte', '1987-01-19', 'Daloa', 'Féminin', '0700000005', 'brigitte@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001'),
(6, 'ENS006', 'ENS2026006', 'COULIBALY Mariam', '1985-03-23', 'Odienné', 'Féminin', '0700000006', 'mariam@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001'),
(7, 'ENS007', 'ENS2026007', 'ADOU Pierre', '1983-08-12', 'Abengourou', 'Masculin', '0700000007', 'pierre@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001'),
(8, 'ENS008', 'ENS2026008', 'BAMBA Fatou', '1989-04-04', 'Man', 'Féminin', '0700000008', 'fatou@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001'),
(9, 'ENS009', 'ENS2026009', 'DIABATE Moussa', '1980-09-09', 'Séguéla', 'Masculin', '0700000009', 'moussa@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001'),
(10, 'ENS010', 'ENS2026010', 'AKA Charles', '1986-06-18', 'San Pedro', 'Masculin', '0700000010', 'charles@eicg.ci', NULL, 'actif', NULL, '2026-07-03 00:34:34', NULL, 'USR001', 'EICG001');

-- --------------------------------------------------------

--
-- Structure de la table `enseignant_matiere`
--

DROP TABLE IF EXISTS `enseignant_matiere`;
CREATE TABLE IF NOT EXISTS `enseignant_matiere` (
  `id_enseignant_matiere` int NOT NULL AUTO_INCREMENT,
  `enseignant_code` varchar(50) NOT NULL,
  `matiere_code` varchar(50) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `created_at_enseignant_matiere` datetime NOT NULL,
  `updated_at_enseignant_matiere` datetime DEFAULT NULL,
  `statut_enseignant_matiere` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  PRIMARY KEY (`id_enseignant_matiere`),
  UNIQUE KEY `uq_enseignant_matiere` (`enseignant_code`,`matiere_code`,`etablissement_code`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `enseignant_matiere`
--

INSERT INTO `enseignant_matiere` (`id_enseignant_matiere`, `enseignant_code`, `matiere_code`, `etablissement_code`, `created_at_enseignant_matiere`, `updated_at_enseignant_matiere`, `statut_enseignant_matiere`) VALUES
(1, 'ENS001', 'MAT001', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(2, 'ENS001', 'MAT002', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(3, 'ENS002', 'MAT003', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(4, 'ENS002', 'MAT004', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(5, 'ENS003', 'MAT005', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(6, 'ENS003', 'MAT006', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(7, 'ENS004', 'MAT007', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(8, 'ENS005', 'MAT008', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(9, 'ENS006', 'MAT009', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(10, 'ENS006', 'MAT010', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(11, 'ENS007', 'MAT011', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(12, 'ENS008', 'MAT012', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(13, 'ENS009', 'MAT013', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(14, 'ENS010', 'MAT014', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif'),
(15, 'ENS010', 'MAT015', 'EICG001', '2026-07-03 00:35:09', NULL, 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `etablissements`
--

DROP TABLE IF EXISTS `etablissements`;
CREATE TABLE IF NOT EXISTS `etablissements` (
  `id_etablissement` int NOT NULL AUTO_INCREMENT,
  `code_etablissement` varchar(50) NOT NULL,
  `libelle_etablissement` varchar(200) NOT NULL,
  `adresse_etablissement` text,
  `telephone_etablissement` varchar(30) DEFAULT NULL,
  `telephone_etablissement2` varchar(30) DEFAULT NULL,
  `email_etablissement` varchar(150) DEFAULT NULL,
  `logo_etablissement` varchar(500) DEFAULT NULL,
  `slogan_etablissement` varchar(200) DEFAULT NULL,
  `created_at_etablissement` datetime NOT NULL,
  `updated_at_etablissement` datetime DEFAULT NULL,
  `statut_etablissement` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  PRIMARY KEY (`id_etablissement`),
  UNIQUE KEY `code_etablissement` (`code_etablissement`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `etablissements`
--

INSERT INTO `etablissements` (`id_etablissement`, `code_etablissement`, `libelle_etablissement`, `adresse_etablissement`, `telephone_etablissement`, `telephone_etablissement2`, `email_etablissement`, `logo_etablissement`, `slogan_etablissement`, `created_at_etablissement`, `updated_at_etablissement`, `statut_etablissement`) VALUES
(1, 'EICG001', 'Ecole Internationale de Commerce et de Gestion', 'Cocody Deux-Plateaux, Abidjan', '+2250700000001', '+2250500000001', 'contact@eicg.ci', 'logo.png', 'Former les leaders de demain', '2026-06-30 19:47:07', NULL, 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

DROP TABLE IF EXISTS `etudiants`;
CREATE TABLE IF NOT EXISTS `etudiants` (
  `id_etudiant` int NOT NULL AUTO_INCREMENT,
  `code_etudiant` varchar(50) NOT NULL,
  `matricule_etudiant` varchar(50) NOT NULL,
  `nom_etudiant` varchar(100) NOT NULL,
  `prenom_etudiant` varchar(255) NOT NULL,
  `date_naissance_etudiant` date DEFAULT NULL,
  `lieu_naissance_etudiant` varchar(255) DEFAULT NULL,
  `sexe_etudiant` varchar(25) DEFAULT NULL,
  `nationalite_etudiant` varchar(100) DEFAULT NULL,
  `lieu_residence_etudiant` text,
  `telephone_etudiant` varchar(50) DEFAULT NULL,
  `email_etudiant` varchar(150) DEFAULT NULL,
  `photo_etudiant` varchar(255) DEFAULT NULL,
  `password_etudiant` varchar(255) DEFAULT NULL,
  `numero_cni` varchar(50) DEFAULT NULL,
  `statut_etudiant` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at_etudiant` datetime NOT NULL,
  `updated_at_etudiant` datetime DEFAULT NULL,
  `user_code` varchar(50) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  PRIMARY KEY (`id_etudiant`),
  UNIQUE KEY `code_etudiant` (`code_etudiant`),
  UNIQUE KEY `matricule_etudiant` (`matricule_etudiant`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id_etudiant`, `code_etudiant`, `matricule_etudiant`, `nom_etudiant`, `prenom_etudiant`, `date_naissance_etudiant`, `lieu_naissance_etudiant`, `sexe_etudiant`, `nationalite_etudiant`, `lieu_residence_etudiant`, `telephone_etudiant`, `email_etudiant`, `photo_etudiant`, `password_etudiant`, `numero_cni`, `statut_etudiant`, `created_at_etudiant`, `updated_at_etudiant`, `user_code`, `etablissement_code`) VALUES
(1, 'ETUD-X5V8FVE8', 'ETUD-X5V8FVE8', 'FILIERE_CODE', 'Camara', '2026-06-10', 'sss', 'Homme', 'Ivoirienne', 'KB', '0566015517', 'lespros13131@gmail.com', NULL, NULL, 'yyuuugigu', 'actif', '2026-06-30 23:08:52', NULL, 'USR001', 'EICG001'),
(2, 'ETUD-LLH6UMFC', 'ETUD-LLH6UMFC', 'FILIERE_CODE', 'Camara', '2026-06-10', 'Bouaké', 'Homme', 'Ivoirienne', 'Bouaké,zone', '0566015519', 'lespros13131a@gmail.com', NULL, NULL, '019919917777', 'actif', '2026-07-01 11:39:55', NULL, 'USR001', 'EICG001'),
(3, 'ETUD-VSKVYA1Y', 'ETUD-VSKVYA1Y', 'COLMAN', 'Camara', '2026-06-10', 'Bouaké', 'Homme', 'Ivoirienne', 'sdsdsd', '0566015500', 'lespros13131ss@gmail.com', NULL, NULL, '019919917777', 'actif', '2026-07-01 12:02:03', NULL, 'USR001', 'EICG001'),
(4, 'ETUD-YW1HPJI9', 'ETUD-YW1HPJI9', 'COLMAN', 'Camara', '2026-06-10', 'Bouaké', 'Homme', 'Ivoirienne', 'qqsqs', '0566015505', 'lespros13131ssss@gmail.com', NULL, NULL, '019919917777', 'actif', '2026-07-01 15:58:13', NULL, 'USR001', 'EICG001'),
(5, 'ETUD-CHCFUWU0', 'BTS20260001', 'PATRICE', 'Kone', '2026-07-03', 'Bouaké', 'Homme', 'Ivoirienne', 'rien', '0566015511', 'lespros131qq3@gmail.com', NULL, NULL, '019919917777', 'actif', '2026-07-03 16:46:38', NULL, 'USR001', 'EICG001'),
(6, 'ETUD-JPJNZMLC', 'BTS202620260703050739', 'PATRICE', 'Kone', '2026-07-03', 'Bouaké', 'Femme', 'Ivoirienne', 'iuftuftgc', '0566015576', 'lespros1313@gmail.com', NULL, NULL, '019919917777', 'actif', '2026-07-03 17:08:39', NULL, 'USR001', 'EICG001'),
(7, 'ETUD-F9H2G43H', 'BTS202620260703070731', 'SANOGO', 'Abou', '2026-07-03', 'Bouaké', 'Homme', 'Ivoirienne', 'ZONE', '0566015584', 'treykasanogo@gmail.com', NULL, NULL, '019919917777', 'actif', '2026-07-03 19:02:31', NULL, 'USR001', 'EICG001');

-- --------------------------------------------------------

--
-- Structure de la table `evenements`
--

DROP TABLE IF EXISTS `evenements`;
CREATE TABLE IF NOT EXISTS `evenements` (
  `id_evenement` int NOT NULL AUTO_INCREMENT,
  `titre_evenement` varchar(255) NOT NULL,
  `image_evenement` varchar(255) DEFAULT NULL,
  `description_evenement` text,
  `is_principal_evenement` tinyint(1) DEFAULT '0',
  `date_creation_evenement` datetime DEFAULT NULL,
  `date_modification_evenement` datetime DEFAULT NULL,
  `statut_evenement` enum('actif','innactif') DEFAULT 'actif',
  PRIMARY KEY (`id_evenement`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `filieres`
--

DROP TABLE IF EXISTS `filieres`;
CREATE TABLE IF NOT EXISTS `filieres` (
  `id_filiere` int NOT NULL AUTO_INCREMENT,
  `code_filiere` varchar(50) NOT NULL,
  `libelle_filiere` varchar(150) NOT NULL,
  `description_filiere` text,
  `etablissement_code` varchar(50) NOT NULL,
  `cycle_code` varchar(50) NOT NULL,
  `created_at_filiere` datetime NOT NULL,
  `updated_at_filiere` datetime DEFAULT NULL,
  `statut_filiere` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `user_code` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_filiere`),
  UNIQUE KEY `code_filiere` (`code_filiere`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `filieres`
--

INSERT INTO `filieres` (`id_filiere`, `code_filiere`, `libelle_filiere`, `description_filiere`, `etablissement_code`, `cycle_code`, `created_at_filiere`, `updated_at_filiere`, `statut_filiere`, `user_code`) VALUES
(1, 'FIL001', 'Informatique', 'Licence Informatique', 'EICG001', 'CYC001', '2026-06-30 19:47:47', NULL, 'actif', 'USR001'),
(2, 'FIL002', 'Gestion Commerciale', 'Licence Gestion Commerciale', 'EICG001', 'CYC001', '2026-06-30 19:47:47', NULL, 'actif', 'USR001'),
(3, 'FIL003', 'Finance Comptabilité', 'Master Finance Comptabilité', 'EICG001', 'CYC002', '2026-06-30 19:47:47', NULL, 'actif', 'USR001'),
(4, 'FIL004', 'Ressources Humaines', 'Master Ressources Humaines', 'EICG001', 'CYC002', '2026-06-30 19:47:47', NULL, 'actif', 'USR001');

-- --------------------------------------------------------

--
-- Structure de la table `galeries`
--

DROP TABLE IF EXISTS `galeries`;
CREATE TABLE IF NOT EXISTS `galeries` (
  `id_galerie` int NOT NULL AUTO_INCREMENT,
  `code_galerie` varchar(50) NOT NULL,
  `type_galerie` enum('photo','video') NOT NULL,
  `titre_galerie` varchar(255) NOT NULL,
  `description_galerie` text,
  `statut_galerie` enum('actif','brouillon','archive') NOT NULL DEFAULT 'actif',
  `etablissement_code` varchar(50) NOT NULL DEFAULT 'EICG001',
  `user_code` varchar(50) DEFAULT NULL,
  `created_at_galerie` datetime NOT NULL,
  `updated_at_galerie` datetime DEFAULT NULL,
  PRIMARY KEY (`id_galerie`),
  UNIQUE KEY `code_galerie` (`code_galerie`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `galeries`
--

INSERT INTO `galeries` (`id_galerie`, `code_galerie`, `type_galerie`, `titre_galerie`, `description_galerie`, `statut_galerie`, `etablissement_code`, `user_code`, `created_at_galerie`, `updated_at_galerie`) VALUES
(1, 'GAL001', 'photo', 'Journée Portes Ouvertes 2025', 'Découverte des filières et des infrastructures de l\'EICG.', 'actif', 'EICG001', 'ADMIN001', '2026-07-03 11:50:42', NULL),
(2, 'GAL002', 'photo', 'Cérémonie de Remise des Diplômes', 'Moments forts de la cérémonie officielle de remise des diplômes.', 'actif', 'EICG001', 'ADMIN001', '2026-07-03 11:50:42', NULL),
(3, 'GAL003', 'video', 'Présentation Officielle de l\'EICG', 'Vidéo institutionnelle présentant le Groupe EICG.', 'actif', 'EICG001', 'ADMIN001', '2026-07-03 11:50:42', NULL),
(4, 'GAL004', 'video', 'Témoignages des Étudiants', 'Retours d\'expérience des étudiants de l\'établissement.', 'actif', 'EICG001', 'ADMIN001', '2026-07-03 11:50:42', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `galerie_medias`
--

DROP TABLE IF EXISTS `galerie_medias`;
CREATE TABLE IF NOT EXISTS `galerie_medias` (
  `id_media` int NOT NULL AUTO_INCREMENT,
  `code_media` varchar(50) NOT NULL,
  `galerie_code` varchar(50) NOT NULL,
  `titre_media` varchar(255) DEFAULT NULL,
  `description_media` text,
  `chemin_media` varchar(255) NOT NULL,
  `statut_media` enum('actif','brouillon','archive') NOT NULL DEFAULT 'actif',
  `created_at_media` datetime NOT NULL,
  `updated_at_media` datetime DEFAULT NULL,
  `ordre_media` int DEFAULT '1',
  `miniature_media` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_media`),
  UNIQUE KEY `code_media` (`code_media`),
  KEY `galerie_code` (`galerie_code`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `galerie_medias`
--

INSERT INTO `galerie_medias` (`id_media`, `code_media`, `galerie_code`, `titre_media`, `description_media`, `chemin_media`, `statut_media`, `created_at_media`, `updated_at_media`, `ordre_media`, `miniature_media`) VALUES
(1, 'MED001', 'GAL001', 'Accueil des visiteurs', 'Accueil des futurs étudiants.', 'photo1.jpg', 'actif', '2026-07-03 11:53:40', NULL, 1, 'photo1.jpg'),
(2, 'MED002', 'GAL001', 'Présentation des filières', 'Présentation des formations.', 'photo2.webp', 'actif', '2026-07-03 11:53:40', NULL, 2, 'photo2.webp'),
(3, 'MED003', 'GAL001', 'Visite des salles', 'Découverte des laboratoires.', 'photo3.webp', 'actif', '2026-07-03 11:53:40', NULL, 3, 'photo3.webp'),
(4, 'MED004', 'GAL001', 'Photo de groupe', 'Photo officielle.', 'photo4.webp', 'actif', '2026-07-03 11:53:40', NULL, 4, 'photo4.webp'),
(5, 'MED005', 'GAL002', 'Ouverture de la cérémonie', 'Discours du Directeur.', 'photo5.webp', 'actif', '2026-07-03 11:53:40', NULL, 1, 'photos/thumbs/diplome1.jpg'),
(6, 'MED006', 'GAL002', 'Remise des attestations', 'Distribution des diplômes.', 'photo6.webp', 'actif', '2026-07-03 11:53:40', NULL, 2, 'photos/thumbs/diplome2.jpg'),
(7, 'MED007', 'GAL002', 'Photo des lauréats', 'Les meilleurs étudiants.', 'photo7.webp', 'actif', '2026-07-03 11:53:40', NULL, 3, 'photos/thumbs/diplome3.jpg'),
(8, 'MED008', 'GAL002', 'Célébration', 'Fin de la cérémonie.', 'photo8.webp', 'actif', '2026-07-03 11:53:40', NULL, 4, 'photos/thumbs/diplome4.jpg'),
(9, 'MED009', 'GAL003', 'Présentation EICG', 'Vidéo officielle.', 'video1.mp4', 'actif', '2026-07-03 11:53:40', NULL, 1, 'video1.mp4'),
(10, 'MED010', 'GAL003', 'Visite virtuelle', 'Découverte du campus.', 'video2.mp4', 'actif', '2026-07-03 11:53:40', NULL, 2, 'video2.mp4'),
(11, 'MED011', 'GAL004', 'Témoignage Informatique', 'Étudiant en Génie Logiciel.', 'video3.mp4', 'actif', '2026-07-03 11:53:40', NULL, 1, 'video3.mp4'),
(12, 'MED012', 'GAL004', 'Témoignage Finance', 'Étudiante en Finance Comptabilité.', 'video4.mp4', 'actif', '2026-07-03 11:53:40', NULL, 2, 'video4.mp4');

-- --------------------------------------------------------

--
-- Structure de la table `inscriptions`
--

DROP TABLE IF EXISTS `inscriptions`;
CREATE TABLE IF NOT EXISTS `inscriptions` (
  `id_inscription` int NOT NULL AUTO_INCREMENT,
  `code_inscription` varchar(50) NOT NULL,
  `etudiant_code` varchar(50) NOT NULL,
  `classe_code` varchar(50) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `annee_code` varchar(50) NOT NULL,
  `user_code` varchar(50) NOT NULL,
  `created_at_inscription` datetime DEFAULT NULL,
  `updated_at_inscription` datetime DEFAULT NULL,
  `montant_scolarite_inscription` decimal(10,2) DEFAULT '0.00',
  `affectation_etat` enum('oui','non') DEFAULT NULL,
  `statut_inscription` enum('valide','solde','annule') DEFAULT 'valide',
  PRIMARY KEY (`id_inscription`),
  UNIQUE KEY `uq_inscription` (`etudiant_code`,`annee_code`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `inscriptions`
--

INSERT INTO `inscriptions` (`id_inscription`, `code_inscription`, `etudiant_code`, `classe_code`, `etablissement_code`, `annee_code`, `user_code`, `created_at_inscription`, `updated_at_inscription`, `montant_scolarite_inscription`, `affectation_etat`, `statut_inscription`) VALUES
(1, 'INSC-0MS993GP', 'ETUD-X5V8FVE8', 'CLS005', 'EICG001', '2026-2027', 'USR001', '2026-06-30 23:08:52', NULL, 0.00, NULL, 'valide'),
(2, 'INSC-8B8D8DRI', 'ETUD-LLH6UMFC', 'CLS002', 'EICG001', '2026-2027', 'USR001', '2026-07-01 11:39:55', NULL, 0.00, NULL, 'valide'),
(3, 'INSC-JF339D0C', 'ETUD-VSKVYA1Y', 'CLS003', 'EICG001', '2026-2027', 'USR001', '2026-07-01 12:02:03', NULL, 0.00, NULL, 'valide'),
(4, 'INSC-GE9W1BGC', 'ETUD-LLH6UMFC', 'CLS004', 'EICG001', '2027-2028', 'USR001', '2026-07-01 15:56:30', NULL, 0.00, NULL, 'valide'),
(5, 'INSC-2NTUNVRZ', 'ETUD-YW1HPJI9', 'CLS003', 'EICG001', '2026-2027', 'USR001', '2026-07-01 15:58:13', NULL, 0.00, NULL, 'valide'),
(7, 'INSC-D0OLSQM9', 'ETUD-CHCFUWU0', 'CLS001', 'EICG001', '2026-2027', 'USR001', '2026-07-03 16:46:38', NULL, 0.00, NULL, 'valide'),
(8, 'INSC-JKIUT30J', 'ETUD-JPJNZMLC', 'CLS003', 'EICG001', '2026-2027', 'USR001', '2026-07-03 17:08:39', NULL, 0.00, NULL, 'valide'),
(9, 'INSC-F2DJIFKO', 'ETUD-F9H2G43H', 'CLS001', 'EICG001', '2026-2027', 'USR001', '2026-07-03 19:02:31', NULL, 0.00, NULL, 'valide');

-- --------------------------------------------------------

--
-- Structure de la table `matieres`
--

DROP TABLE IF EXISTS `matieres`;
CREATE TABLE IF NOT EXISTS `matieres` (
  `id_matiere` int NOT NULL AUTO_INCREMENT,
  `code_matiere` varchar(30) NOT NULL,
  `libelle_matiere` varchar(150) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `user_code` varchar(50) DEFAULT NULL,
  `created_at_matiere` datetime NOT NULL,
  `updated_at_matiere` datetime DEFAULT NULL,
  `statut_matiere` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  PRIMARY KEY (`id_matiere`),
  UNIQUE KEY `code_matiere` (`code_matiere`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `matieres`
--

INSERT INTO `matieres` (`id_matiere`, `code_matiere`, `libelle_matiere`, `etablissement_code`, `user_code`, `created_at_matiere`, `updated_at_matiere`, `statut_matiere`) VALUES
(1, 'MAT001', 'Algorithmique', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(2, 'MAT002', 'Programmation C', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(3, 'MAT003', 'Programmation Web', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(4, 'MAT004', 'Base de données', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(5, 'MAT005', 'Réseaux Informatiques', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(6, 'MAT006', 'Système d\'exploitation', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(7, 'MAT007', 'Mathématiques', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(8, 'MAT008', 'Comptabilité Générale', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(9, 'MAT009', 'Gestion Commerciale', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(10, 'MAT010', 'Marketing', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(11, 'MAT011', 'Finance', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(12, 'MAT012', 'Gestion RH', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(13, 'MAT013', 'Communication', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(14, 'MAT014', 'Anglais', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif'),
(15, 'MAT015', 'Droit', 'EICG001', 'USR001', '2026-07-03 00:32:47', NULL, 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id_message` int NOT NULL AUTO_INCREMENT,
  `objet_message` varchar(255) NOT NULL,
  `description_message` text NOT NULL,
  `statut_message` enum('en_attente','envoye','vue','archive') DEFAULT 'en_attente',
  `created_at_message` datetime DEFAULT NULL,
  `update_at_message` datetime DEFAULT NULL,
  PRIMARY KEY (`id_message`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `niveaux`
--

DROP TABLE IF EXISTS `niveaux`;
CREATE TABLE IF NOT EXISTS `niveaux` (
  `id_niveau` int NOT NULL AUTO_INCREMENT,
  `code_niveau` varchar(50) NOT NULL,
  `libelle_niveau` varchar(100) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `created_at_niveau` datetime NOT NULL,
  `updated_at_niveau` datetime DEFAULT NULL,
  `statut_niveau` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  PRIMARY KEY (`id_niveau`),
  UNIQUE KEY `uq_niveau_filiere` (`code_niveau`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `niveaux`
--

INSERT INTO `niveaux` (`id_niveau`, `code_niveau`, `libelle_niveau`, `etablissement_code`, `created_at_niveau`, `updated_at_niveau`, `statut_niveau`) VALUES
(1, 'NIV001', 'Licence 1', 'EICG001', '2026-06-30 22:33:02', NULL, 'actif'),
(2, 'NIV002', 'Licence 2', 'EICG001', '2026-06-30 22:33:02', NULL, 'actif'),
(3, 'NIV003', 'Licence 3', 'EICG001', '2026-06-30 22:33:02', NULL, 'actif'),
(4, 'NIV004', 'Master 1', 'EICG001', '2026-06-30 22:33:02', NULL, 'actif'),
(5, 'NIV005', 'Master 2', 'EICG001', '2026-06-30 22:33:02', NULL, 'actif'),
(6, 'NIV006', 'Doctorat 1', 'EICG001', '2026-06-30 22:33:02', NULL, 'actif'),
(7, 'NIV007', 'Doctorat 2', 'EICG001', '2026-06-30 22:33:02', NULL, 'actif'),
(8, 'NIV008', 'Doctorat 3', 'EICG001', '2026-06-30 22:33:02', NULL, 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `notes`
--

DROP TABLE IF EXISTS `notes`;
CREATE TABLE IF NOT EXISTS `notes` (
  `id_note` int NOT NULL AUTO_INCREMENT,
  `code_note` varchar(50) NOT NULL,
  `valeur_note` decimal(5,2) NOT NULL,
  `type_evaluation_code` varchar(50) NOT NULL,
  `observations` text,
  `inscription_code` varchar(50) NOT NULL,
  `matiere_code` varchar(50) NOT NULL,
  `semestre_code` varchar(50) NOT NULL,
  `user_code` varchar(50) DEFAULT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `created_at_note` datetime NOT NULL,
  `updated_at_note` datetime DEFAULT NULL,
  `statut_note` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  PRIMARY KEY (`id_note`),
  UNIQUE KEY `code_note` (`code_note`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiements`
--

DROP TABLE IF EXISTS `paiements`;
CREATE TABLE IF NOT EXISTS `paiements` (
  `id_paiement` int NOT NULL AUTO_INCREMENT,
  `code_paiement` varchar(50) NOT NULL,
  `montant_paiement` decimal(12,2) NOT NULL,
  `date_paiement` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `statut_paiement` enum('en_attente','confirme','annule','rembourse','echoue') NOT NULL DEFAULT 'confirme',
  `reference_paiement` varchar(100) DEFAULT NULL,
  `observations` text,
  `type_paiement` varchar(100) NOT NULL,
  `mode_paiement` varchar(50) NOT NULL,
  `user_code` varchar(50) DEFAULT NULL,
  `annee_code` varchar(50) DEFAULT NULL,
  `etablissement_code` varchar(50) DEFAULT NULL,
  `inscription_code` varchar(50) NOT NULL,
  PRIMARY KEY (`id_paiement`),
  UNIQUE KEY `code_paiement` (`code_paiement`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `paiements`
--

INSERT INTO `paiements` (`id_paiement`, `code_paiement`, `montant_paiement`, `date_paiement`, `statut_paiement`, `reference_paiement`, `observations`, `type_paiement`, `mode_paiement`, `user_code`, `annee_code`, `etablissement_code`, `inscription_code`) VALUES
(1, 'PAY001', 250000.00, '2026-07-01 09:15:00', 'confirme', 'OM20260701001', 'Première tranche', 'Scolarité', 'Orange Money', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ'),
(2, 'PAY002', 150000.00, '2026-07-02 10:45:00', 'confirme', 'WV20260702001', 'Deuxième tranche', 'Scolarité', 'Wave', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ'),
(3, 'PAY003', 50000.00, '2026-07-03 08:30:00', 'confirme', 'ESP20260703001', 'Frais d\'inscription', 'Inscription', 'Espèces', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ'),
(4, 'PAY004', 100000.00, '2026-07-04 11:20:00', 'en_attente', 'VIR20260704001', 'Virement en cours', 'Scolarité', 'Virement', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ'),
(5, 'PAY005', 75000.00, '2026-07-05 14:10:00', 'confirme', 'CHQ20260705001', 'Paiement par chèque', 'Uniforme', 'Chèque', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ'),
(6, 'PAY006', 30000.00, '2026-07-06 15:30:00', 'annule', 'OM20260706001', 'Paiement annulé', 'Bibliothèque', 'Orange Money', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ'),
(7, 'PAY007', 120000.00, '2026-07-07 09:00:00', 'confirme', 'WV20260707001', 'Paiement laboratoire', 'Laboratoire', 'Wave', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ'),
(8, 'PAY008', 50000.00, '2026-07-08 13:45:00', 'rembourse', 'ESP20260708001', 'Remboursement effectué', 'Caution', 'Espèces', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ'),
(9, 'PAY009', 200000.00, '2026-07-09 10:10:00', 'confirme', 'VIR20260709001', 'Troisième tranche', 'Scolarité', 'Virement', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ'),
(10, 'PAY010', 25000.00, '2026-07-10 16:20:00', 'confirme', 'OM20260710001', 'Paiement des examens', 'Examen', 'Orange Money', 'USR001', '2026-2027', 'EICG001', 'INSC-2NTUNVRZ');

-- --------------------------------------------------------

--
-- Structure de la table `parents`
--

DROP TABLE IF EXISTS `parents`;
CREATE TABLE IF NOT EXISTS `parents` (
  `id_parent` int NOT NULL AUTO_INCREMENT,
  `code_parent` varchar(100) NOT NULL,
  `nom_pere` varchar(255) DEFAULT NULL,
  `telephone_pere` varchar(30) DEFAULT NULL,
  `profession_pere` varchar(100) DEFAULT NULL,
  `nom_mere` varchar(255) DEFAULT NULL,
  `telephone_mere` varchar(30) DEFAULT NULL,
  `profession_mere` varchar(100) DEFAULT NULL,
  `nom_tuteur` varchar(255) DEFAULT NULL,
  `telephone_tuteur` varchar(30) DEFAULT NULL,
  `created_at_parent` datetime NOT NULL,
  `updated_at_parent` datetime DEFAULT NULL,
  `etudiant_code` varchar(50) NOT NULL,
  `user_code` varchar(50) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  PRIMARY KEY (`id_parent`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `salles`
--

DROP TABLE IF EXISTS `salles`;
CREATE TABLE IF NOT EXISTS `salles` (
  `id_salle` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `code_salle` varchar(20) NOT NULL,
  `libelle_salle` varchar(100) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `user_code` varchar(50) NOT NULL,
  `statut_salle` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_salle`),
  UNIQUE KEY `id_salle` (`id_salle`),
  UNIQUE KEY `code_salle` (`code_salle`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `salles`
--

INSERT INTO `salles` (`id_salle`, `code_salle`, `libelle_salle`, `etablissement_code`, `user_code`, `statut_salle`, `created_at`, `updated_at`) VALUES
(1, 'SAL001', 'Salle A1', 'EICG001', 'USR001', 'actif', '2026-07-03 00:35:09', NULL),
(2, 'SAL002', 'Salle A2', 'EICG001', 'USR001', 'actif', '2026-07-03 00:35:09', NULL),
(3, 'SAL003', 'Salle A3', 'EICG001', 'USR001', 'actif', '2026-07-03 00:35:09', NULL),
(4, 'SAL004', 'Salle B1', 'EICG001', 'USR001', 'actif', '2026-07-03 00:35:09', NULL),
(5, 'SAL005', 'Salle B2', 'EICG001', 'USR001', 'actif', '2026-07-03 00:35:09', NULL),
(6, 'SAL006', 'Laboratoire Info', 'EICG001', 'USR001', 'actif', '2026-07-03 00:35:09', NULL),
(7, 'SAL007', 'Salle Finance', 'EICG001', 'USR001', 'actif', '2026-07-03 00:35:09', NULL),
(8, 'SAL008', 'Amphi Principal', 'EICG001', 'USR001', 'actif', '2026-07-03 00:35:09', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `scolarites`
--

DROP TABLE IF EXISTS `scolarites`;
CREATE TABLE IF NOT EXISTS `scolarites` (
  `id_scolarite` int NOT NULL AUTO_INCREMENT,
  `code_scolarite` varchar(50) NOT NULL,
  `montant_scolarite` decimal(12,2) NOT NULL,
  `niveau_code` varchar(50) DEFAULT NULL,
  `filiere_code` varchar(50) DEFAULT NULL,
  `annee_code` varchar(50) DEFAULT NULL,
  `user_code` varchar(50) DEFAULT NULL,
  `statut_scolarite` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at_scolarite` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at_scolarite` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_scolarite`),
  UNIQUE KEY `code_scolarite` (`code_scolarite`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `semestres`
--

DROP TABLE IF EXISTS `semestres`;
CREATE TABLE IF NOT EXISTS `semestres` (
  `id_semestre` int NOT NULL AUTO_INCREMENT,
  `code_semestre` varchar(50) NOT NULL,
  `libelle_semestre` varchar(50) NOT NULL,
  `etablissement_code` varchar(50) NOT NULL,
  `annee_code` varchar(50) NOT NULL,
  `date_debut_semestre` date DEFAULT NULL,
  `date_fin_semestre` date DEFAULT NULL,
  `created_at_semestre` datetime NOT NULL,
  `updated_at_semestre` datetime DEFAULT NULL,
  `user_code` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_semestre`),
  UNIQUE KEY `uq_semestre` (`code_semestre`,`annee_code`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `code_user` varchar(50) NOT NULL,
  `nom_user` varchar(100) NOT NULL,
  `prenom_user` varchar(100) NOT NULL,
  `email_user` varchar(150) NOT NULL,
  `password_user` varchar(255) NOT NULL,
  `telephone_user` varchar(30) DEFAULT NULL,
  `photo_user` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `last_connexion` datetime DEFAULT NULL,
  `token_user` varchar(255) DEFAULT NULL,
  `etablissement_code` varchar(50) DEFAULT NULL,
  `created_at_user` datetime NOT NULL,
  `updated_at_user` datetime DEFAULT NULL,
  `statut_user` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email_user` (`email_user`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `code_user`, `nom_user`, `prenom_user`, `email_user`, `password_user`, `telephone_user`, `photo_user`, `last_connexion`, `token_user`, `etablissement_code`, `created_at_user`, `updated_at_user`, `statut_user`) VALUES
(1, 'USR001', 'Administrateur', 'Principal', 'admin@eicg.ci', '$2y$10$abcdefghijklmnopqrstuv123456789abcdefghijklmnopqrstuv', '+2250701010101', 'admin.png', NULL, NULL, 'EICG001', '2026-06-30 19:47:25', NULL, 'actif');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
