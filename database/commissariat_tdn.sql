-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 02, 2026 at 06:41 PM
-- Server version: 8.0.42
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `commissariat_tdn`
--

-- --------------------------------------------------------

--
-- Table structure for table `affaires`
--

DROP TABLE IF EXISTS `affaires`;
CREATE TABLE IF NOT EXISTS `affaires` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `numero_affaire` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `enqueteur_id` bigint UNSIGNED NOT NULL,
  `commissaire_id` bigint UNSIGNED DEFAULT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qualification_penale` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_ouverture` datetime NOT NULL,
  `statut` enum('OUVERTE','EN_COURS_INSTRUCTION','TRANSMISE_PARQUET','CLOTUREE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OUVERTE',
  `note_cloture` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `affaires_numero_affaire_unique` (`numero_affaire`),
  KEY `affaires_enqueteur_id_foreign` (`enqueteur_id`),
  KEY `affaires_commissaire_id_foreign` (`commissaire_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `affaires`
--

INSERT INTO `affaires` (`id`, `numero_affaire`, `enqueteur_id`, `commissaire_id`, `titre`, `qualification_penale`, `date_ouverture`, `statut`, `note_cloture`, `created_at`, `updated_at`) VALUES
(1, 'AFF-2026-000001', 3, 2, 'Affaire de vol', 'Vol', '2026-12-02 00:23:11', 'EN_COURS_INSTRUCTION', NULL, '2026-12-02 05:23:11', '2026-12-02 05:28:19');

-- --------------------------------------------------------

--
-- Table structure for table `affaire_plainte`
--

DROP TABLE IF EXISTS `affaire_plainte`;
CREATE TABLE IF NOT EXISTS `affaire_plainte` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `affaire_id` bigint UNSIGNED NOT NULL,
  `plainte_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `affaire_plainte_affaire_id_foreign` (`affaire_id`),
  KEY `affaire_plainte_plainte_id_foreign` (`plainte_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `affaire_plainte`
--

INSERT INTO `affaire_plainte` (`id`, `affaire_id`, `plainte_id`, `created_at`, `updated_at`) VALUES
(1, 1, 3, '2026-12-02 05:23:11', '2026-12-02 05:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `affectations`
--

DROP TABLE IF EXISTS `affectations`;
CREATE TABLE IF NOT EXISTS `affectations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `personnel_id` bigint UNSIGNED NOT NULL,
  `unite_ou_service` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `poste` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `est_actuelle` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `affectations_personnel_id_foreign` (`personnel_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `affectations`
--

INSERT INTO `affectations` (`id`, `personnel_id`, `unite_ou_service`, `poste`, `date_debut`, `date_fin`, `est_actuelle`, `created_at`, `updated_at`) VALUES
(1, 1, 'Administration & RH', 'Administration & RH', '2026-06-01', NULL, 1, '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(2, 2, 'Commandement', 'Commandement', '2026-06-01', NULL, 1, '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(3, 3, 'Police Judiciaire', 'Police Judiciaire', '2026-06-01', NULL, 1, '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(4, 4, 'Accueil & Patrouille', 'Accueil & Patrouille', '2026-06-01', NULL, 1, '2026-12-02 00:48:46', '2026-12-02 00:48:46');

-- --------------------------------------------------------

--
-- Table structure for table `attribution_equipements`
--

DROP TABLE IF EXISTS `attribution_equipements`;
CREATE TABLE IF NOT EXISTS `attribution_equipements` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `personnel_id` bigint UNSIGNED NOT NULL,
  `equipement_id` bigint UNSIGNED NOT NULL,
  `date_sortie` datetime NOT NULL,
  `date_retour` datetime DEFAULT NULL,
  `kilometrage_depart` int DEFAULT NULL,
  `kilometrage_retour` int DEFAULT NULL,
  `observation_retour` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attribution_equipements_personnel_id_foreign` (`personnel_id`),
  KEY `attribution_equipements_equipement_id_foreign` (`equipement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auditions`
--

DROP TABLE IF EXISTS `auditions`;
CREATE TABLE IF NOT EXISTS `auditions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `affaire_id` bigint UNSIGNED NOT NULL,
  `personne_id` bigint UNSIGNED NOT NULL,
  `policier_id` bigint UNSIGNED NOT NULL,
  `date_audition` datetime NOT NULL,
  `qualite_personne` enum('VICTIME','TEMOIN','SUSPECT') COLLATE utf8mb4_unicode_ci NOT NULL,
  `compte_rendu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `auditions_affaire_id_foreign` (`affaire_id`),
  KEY `auditions_personne_id_foreign` (`personne_id`),
  KEY `auditions_policier_id_foreign` (`policier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `adresse_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` enum('CREATE','READ','UPDATE','DELETE') COLLATE utf8mb4_unicode_ci NOT NULL,
  `modele_cible` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modele_id` bigint UNSIGNED DEFAULT NULL,
  `anciennes_valeurs` json DEFAULT NULL,
  `nouvelles_valeurs` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `adresse_ip`, `action`, `modele_cible`, `modele_id`, `anciennes_valeurs`, `nouvelles_valeurs`, `created_at`) VALUES
(1, NULL, '127.0.0.1', 'CREATE', 'User', 1, NULL, '{\"id\": 1, \"role\": \"Admin\", \"email\": \"admin@pnh.ht\", \"est_actif\": true, \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\"}', '2026-12-02 00:48:46'),
(2, NULL, '127.0.0.1', 'CREATE', 'Personnel', 1, NULL, '{\"id\": 1, \"nom\": \"Baptiste\", \"sexe\": \"M\", \"grade\": \"Inspecteur Principal\", \"prenom\": \"Jean\", \"adresse\": \"Cap-Haïtien, Nord, Haïti\", \"user_id\": 1, \"matricule\": \"PNH-ADM-001\", \"telephone\": \"+509 3700-1001\", \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\", \"date_naissance\": \"1988-05-15 00:00:00\"}', '2026-12-02 00:48:46'),
(3, NULL, '127.0.0.1', 'CREATE', 'Affectation', 1, NULL, '{\"id\": 1, \"poste\": \"Administration & RH\", \"date_fin\": null, \"created_at\": \"2026-12-01 19:48:46\", \"date_debut\": \"2026-06-01 00:00:00\", \"updated_at\": \"2026-12-01 19:48:46\", \"est_actuelle\": true, \"personnel_id\": 1, \"unite_ou_service\": \"Administration & RH\"}', '2026-12-02 00:48:46'),
(4, NULL, '127.0.0.1', 'CREATE', 'User', 2, NULL, '{\"id\": 2, \"role\": \"Commissaire\", \"email\": \"commissaire@pnh.ht\", \"est_actif\": true, \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\"}', '2026-12-02 00:48:46'),
(5, NULL, '127.0.0.1', 'CREATE', 'Personnel', 2, NULL, '{\"id\": 2, \"nom\": \"Toussaint\", \"sexe\": \"F\", \"grade\": \"Commissaire de Police\", \"prenom\": \"Marie\", \"adresse\": \"Cap-Haïtien, Nord, Haïti\", \"user_id\": 2, \"matricule\": \"PNH-COM-001\", \"telephone\": \"+509 3700-1002\", \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\", \"date_naissance\": \"1988-05-15 00:00:00\"}', '2026-12-02 00:48:46'),
(6, NULL, '127.0.0.1', 'CREATE', 'Affectation', 2, NULL, '{\"id\": 2, \"poste\": \"Commandement\", \"date_fin\": null, \"created_at\": \"2026-12-01 19:48:46\", \"date_debut\": \"2026-06-01 00:00:00\", \"updated_at\": \"2026-12-01 19:48:46\", \"est_actuelle\": true, \"personnel_id\": 2, \"unite_ou_service\": \"Commandement\"}', '2026-12-02 00:48:46'),
(7, NULL, '127.0.0.1', 'CREATE', 'User', 3, NULL, '{\"id\": 3, \"role\": \"Policier\", \"email\": \"policier@pnh.ht\", \"est_actif\": true, \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\"}', '2026-12-02 00:48:46'),
(8, NULL, '127.0.0.1', 'CREATE', 'Personnel', 3, NULL, '{\"id\": 3, \"nom\": \"Dessalines\", \"sexe\": \"M\", \"grade\": \"Inspecteur de Police\", \"prenom\": \"Pierre\", \"adresse\": \"Cap-Haïtien, Nord, Haïti\", \"user_id\": 3, \"matricule\": \"PNH-POL-001\", \"telephone\": \"+509 3700-1003\", \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\", \"date_naissance\": \"1988-05-15 00:00:00\"}', '2026-12-02 00:48:46'),
(9, NULL, '127.0.0.1', 'CREATE', 'Affectation', 3, NULL, '{\"id\": 3, \"poste\": \"Police Judiciaire\", \"date_fin\": null, \"created_at\": \"2026-12-01 19:48:46\", \"date_debut\": \"2026-06-01 00:00:00\", \"updated_at\": \"2026-12-01 19:48:46\", \"est_actuelle\": true, \"personnel_id\": 3, \"unite_ou_service\": \"Police Judiciaire\"}', '2026-12-02 00:48:46'),
(10, NULL, '127.0.0.1', 'CREATE', 'User', 4, NULL, '{\"id\": 4, \"role\": \"Agent\", \"email\": \"agent@pnh.ht\", \"est_actif\": true, \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\"}', '2026-12-02 00:48:46'),
(11, NULL, '127.0.0.1', 'CREATE', 'Personnel', 4, NULL, '{\"id\": 4, \"nom\": \"Michel\", \"sexe\": \"F\", \"grade\": \"Agent II\", \"prenom\": \"Claire\", \"adresse\": \"Cap-Haïtien, Nord, Haïti\", \"user_id\": 4, \"matricule\": \"PNH-AGT-001\", \"telephone\": \"+509 3700-1004\", \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\", \"date_naissance\": \"1988-05-15 00:00:00\"}', '2026-12-02 00:48:46'),
(12, NULL, '127.0.0.1', 'CREATE', 'Affectation', 4, NULL, '{\"id\": 4, \"poste\": \"Accueil & Patrouille\", \"date_fin\": null, \"created_at\": \"2026-12-01 19:48:46\", \"date_debut\": \"2026-06-01 00:00:00\", \"updated_at\": \"2026-12-01 19:48:46\", \"est_actuelle\": true, \"personnel_id\": 4, \"unite_ou_service\": \"Accueil & Patrouille\"}', '2026-12-02 00:48:46'),
(13, NULL, '127.0.0.1', 'CREATE', 'Conge', 1, NULL, '{\"id\": 1, \"motif\": \"Congé annuel autorisé\", \"statut\": \"VALIDE\", \"date_fin\": \"2026-12-06 00:00:00\", \"created_at\": \"2026-12-01 19:48:46\", \"date_debut\": \"2026-11-29 00:00:00\", \"updated_at\": \"2026-12-01 19:48:46\", \"personnel_id\": 4}', '2026-12-02 00:48:46'),
(14, NULL, '127.0.0.1', 'CREATE', 'Equipement', 1, NULL, '{\"id\": 1, \"etat\": \"OPERATIONNEL\", \"statut\": \"DISPONIBLE\", \"categorie\": \"VEHICULE\", \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\", \"code_equipement\": \"EQ-VEH-001\", \"kilometrage_actuel\": 24500, \"numero_serie_ou_plaque\": \"SE-1042\"}', '2026-12-02 00:48:46'),
(15, NULL, '127.0.0.1', 'CREATE', 'Equipement', 2, NULL, '{\"id\": 2, \"etat\": \"OPERATIONNEL\", \"statut\": \"DISPONIBLE\", \"categorie\": \"ARME\", \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\", \"code_equipement\": \"EQ-ARM-001\", \"kilometrage_actuel\": null, \"numero_serie_ou_plaque\": \"GLK19-88412\"}', '2026-12-02 00:48:46'),
(16, NULL, '127.0.0.1', 'CREATE', 'Equipement', 3, NULL, '{\"id\": 3, \"etat\": \"OPERATIONNEL\", \"statut\": \"DISPONIBLE\", \"categorie\": \"RADIO\", \"created_at\": \"2026-12-01 19:48:46\", \"updated_at\": \"2026-12-01 19:48:46\", \"code_equipement\": \"EQ-RAD-001\", \"kilometrage_actuel\": null, \"numero_serie_ou_plaque\": \"MOT-77390\"}', '2026-12-02 00:48:46');

-- --------------------------------------------------------

--
-- Table structure for table `avenant_plaintes`
--

DROP TABLE IF EXISTS `avenant_plaintes`;
CREATE TABLE IF NOT EXISTS `avenant_plaintes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `plainte_id` bigint UNSIGNED NOT NULL,
  `policier_id` bigint UNSIGNED NOT NULL,
  `numero_avenant` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_ajout` datetime NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `avenant_plaintes_numero_avenant_unique` (`numero_avenant`),
  KEY `avenant_plaintes_plainte_id_foreign` (`plainte_id`),
  KEY `avenant_plaintes_policier_id_foreign` (`policier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-pnh-opj-045|127.0.0.1', 'i:3;', 1796235705),
('laravel-cache-pnh-opj-045|127.0.0.1:timer', 'i:1796235705;', 1796235705);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conges`
--

DROP TABLE IF EXISTS `conges`;
CREATE TABLE IF NOT EXISTS `conges` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `personnel_id` bigint UNSIGNED NOT NULL,
  `valide_par` bigint UNSIGNED DEFAULT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `motif` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` enum('EN_ATTENTE','VALIDE','REFUSE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EN_ATTENTE',
  `motif_refus` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `conges_personnel_id_foreign` (`personnel_id`),
  KEY `conges_valide_par_foreign` (`valide_par`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conges`
--

INSERT INTO `conges` (`id`, `personnel_id`, `valide_par`, `date_debut`, `date_fin`, `motif`, `statut`, `motif_refus`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, '2026-11-29', '2026-12-06', 'Congé annuel autorisé', 'VALIDE', NULL, '2026-12-02 00:48:46', '2026-12-02 00:48:46');

-- --------------------------------------------------------

--
-- Table structure for table `equipements`
--

DROP TABLE IF EXISTS `equipements`;
CREATE TABLE IF NOT EXISTS `equipements` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `code_equipement` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categorie` enum('ARME','VEHICULE','RADIO','AUTRE') COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero_serie_ou_plaque` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kilometrage_actuel` int DEFAULT NULL,
  `etat` enum('OPERATIONNEL','EN_MAINTENANCE','HORS_SERVICE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OPERATIONNEL',
  `statut` enum('DISPONIBLE','ATTRIBUE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DISPONIBLE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `equipements_code_equipement_unique` (`code_equipement`),
  UNIQUE KEY `equipements_numero_serie_ou_plaque_unique` (`numero_serie_ou_plaque`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `equipements`
--

INSERT INTO `equipements` (`id`, `code_equipement`, `categorie`, `numero_serie_ou_plaque`, `kilometrage_actuel`, `etat`, `statut`, `created_at`, `updated_at`) VALUES
(1, 'EQ-VEH-001', 'VEHICULE', 'SE-1042', 24500, 'OPERATIONNEL', 'DISPONIBLE', '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(2, 'EQ-ARM-001', 'ARME', 'GLK19-88412', NULL, 'OPERATIONNEL', 'DISPONIBLE', '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(3, 'EQ-RAD-001', 'RADIO', 'MOT-77390', NULL, 'OPERATIONNEL', 'DISPONIBLE', '2026-12-02 00:48:46', '2026-12-02 00:48:46');

-- --------------------------------------------------------

--
-- Table structure for table `equipement_patrouille`
--

DROP TABLE IF EXISTS `equipement_patrouille`;
CREATE TABLE IF NOT EXISTS `equipement_patrouille` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patrouille_id` bigint UNSIGNED NOT NULL,
  `equipement_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `equipement_patrouille_patrouille_id_foreign` (`patrouille_id`),
  KEY `equipement_patrouille_equipement_id_foreign` (`equipement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `garde_a_vues`
--

DROP TABLE IF EXISTS `garde_a_vues`;
CREATE TABLE IF NOT EXISTS `garde_a_vues` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `numero_ecrou` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `affaire_id` bigint UNSIGNED NOT NULL,
  `suspect_id` bigint UNSIGNED NOT NULL,
  `policier_id` bigint UNSIGNED NOT NULL,
  `date_heure_debut` datetime NOT NULL,
  `date_heure_fin_legale` datetime NOT NULL,
  `motif` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `droits_notifies` tinyint(1) NOT NULL DEFAULT '0',
  `inventaire_fouille` text COLLATE utf8mb4_unicode_ci,
  `numero_cellule` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` enum('EN_GAV','LIBERE','DEFERE_PARQUET','DETENTION_PROVISOIRE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EN_GAV',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `garde_a_vues_numero_ecrou_unique` (`numero_ecrou`),
  KEY `garde_a_vues_affaire_id_foreign` (`affaire_id`),
  KEY `garde_a_vues_suspect_id_foreign` (`suspect_id`),
  KEY `garde_a_vues_policier_id_foreign` (`policier_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `garde_a_vues`
--

INSERT INTO `garde_a_vues` (`id`, `numero_ecrou`, `affaire_id`, `suspect_id`, `policier_id`, `date_heure_debut`, `date_heure_fin_legale`, `motif`, `droits_notifies`, `inventaire_fouille`, `numero_cellule`, `statut`, `created_at`, `updated_at`) VALUES
(1, 'GAV-2026-000001', 1, 3, 2, '2026-11-30 19:29:00', '2026-12-02 19:29:00', 'Flagrant delit de vol', 1, 'Porte-feuille contenant 500 Gourdes, une montre, un téléphone samsung A10', 'Cellule 04', 'EN_GAV', '2026-12-02 05:30:38', '2026-12-02 05:30:38');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_21_002230_create_equipements_table', 1),
(5, '2026_11_21_002234_create_personnels_table', 1),
(6, '2026_11_21_002235_create_affectations_table', 1),
(7, '2026_11_21_002236_create_conges_table', 1),
(8, '2026_11_21_002237_create_audit_logs_table', 1),
(9, '2026_11_21_002238_create_personnes_table', 1),
(10, '2026_11_21_002239_create_plaintes_table', 1),
(11, '2026_11_21_002240_create_avenant_plaintes_table', 1),
(12, '2026_11_21_002241_create_affaires_table', 1),
(13, '2026_11_21_002242_create_auditions_table', 1),
(14, '2026_11_21_002243_create_piece_convictions_table', 1),
(15, '2026_11_21_002244_create_garde_a_vues_table', 1),
(16, '2026_11_21_002245_create_transferts_table', 1),
(17, '2026_11_21_002247_create_attribution_equipements_table', 1),
(18, '2026_11_21_002248_create_patrouilles_table', 1),
(19, '2026_11_21_003056_create_plainte_temoin_table', 1),
(20, '2026_11_21_003057_create_affaire_plainte_table', 1),
(21, '2026_11_21_003058_create_patrouille_personnel_table', 1),
(22, '2026_11_21_003059_create_personnel_transfert_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patrouilles`
--

DROP TABLE IF EXISTS `patrouilles`;
CREATE TABLE IF NOT EXISTS `patrouilles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `numero_mission` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `commissaire_id` bigint UNSIGNED NOT NULL,
  `secteur` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_heure_debut` datetime NOT NULL,
  `date_heure_fin` datetime NOT NULL,
  `rapport` text COLLATE utf8mb4_unicode_ci,
  `statut` enum('PLANIFIEE','EN_COURS','TERMINEE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PLANIFIEE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `patrouilles_numero_mission_unique` (`numero_mission`),
  KEY `patrouilles_commissaire_id_foreign` (`commissaire_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patrouille_personnel`
--

DROP TABLE IF EXISTS `patrouille_personnel`;
CREATE TABLE IF NOT EXISTS `patrouille_personnel` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patrouille_id` bigint UNSIGNED NOT NULL,
  `personnel_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `patrouille_personnel_patrouille_id_foreign` (`patrouille_id`),
  KEY `patrouille_personnel_personnel_id_foreign` (`personnel_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personnels`
--

DROP TABLE IF EXISTS `personnels`;
CREATE TABLE IF NOT EXISTS `personnels` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `matricule` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sexe` enum('M','F') COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_naissance` date NOT NULL,
  `grade` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `solde_conges` int NOT NULL DEFAULT '20',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personnels_matricule_unique` (`matricule`),
  KEY `personnels_user_id_foreign` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personnels`
--

INSERT INTO `personnels` (`id`, `user_id`, `matricule`, `nom`, `prenom`, `sexe`, `date_naissance`, `grade`, `adresse`, `telephone`, `solde_conges`, `created_at`, `updated_at`) VALUES
(1, 1, 'PNH-ADM-001', 'Baptiste', 'Jean', 'M', '1988-05-15', 'Inspecteur Principal', 'Cap-Haïtien, Nord, Haïti', '+509 3700-1001', 20, '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(2, 2, 'PNH-COM-001', 'Toussaint', 'Marie', 'F', '1988-05-15', 'Commissaire de Police', 'Cap-Haïtien, Nord, Haïti', '+509 3700-1002', 20, '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(3, 3, 'PNH-POL-001', 'Dessalines', 'Pierre', 'M', '1988-05-15', 'Inspecteur de Police', 'Cap-Haïtien, Nord, Haïti', '+509 3700-1003', 20, '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(4, 4, 'PNH-AGT-001', 'Michel', 'Claire', 'F', '1988-05-15', 'Agent II', 'Cap-Haïtien, Nord, Haïti', '+509 3700-1004', 20, '2026-12-02 00:48:46', '2026-12-02 00:48:46');

-- --------------------------------------------------------

--
-- Table structure for table `personnel_transfert`
--

DROP TABLE IF EXISTS `personnel_transfert`;
CREATE TABLE IF NOT EXISTS `personnel_transfert` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `transfert_id` bigint UNSIGNED NOT NULL,
  `personnel_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `personnel_transfert_transfert_id_foreign` (`transfert_id`),
  KEY `personnel_transfert_personnel_id_foreign` (`personnel_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personnes`
--

DROP TABLE IF EXISTS `personnes`;
CREATE TABLE IF NOT EXISTS `personnes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sexe` enum('M','F') COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_naissance` date NOT NULL,
  `a_piece_identite` tinyint(1) NOT NULL DEFAULT '1',
  `type_piece` enum('CIN','NIF','PROVISOIRE') COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero_piece` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `commune` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adresse_complete` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personnes_numero_piece_unique` (`numero_piece`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personnes`
--

INSERT INTO `personnes` (`id`, `nom`, `prenom`, `sexe`, `date_naissance`, `a_piece_identite`, `type_piece`, `numero_piece`, `commune`, `adresse_complete`, `telephone`, `created_at`, `updated_at`) VALUES
(1, 'Etienne', 'Weel-Hander', 'M', '2005-02-08', 1, 'NIF', '445-345-786-9', 'Ti koulin', 'Gd Rue Ti koulin #12', '+509 4078-0272', '2026-12-02 03:56:03', '2026-12-02 03:56:03'),
(2, 'Pierre', 'Antoinette', 'F', '2003-05-06', 1, 'CIN', '1253457869', 'Trou du nord', 'Trou du nord rue du marché', '+509 3700-1004', '2026-12-02 04:45:07', '2026-12-02 04:45:07'),
(3, 'Joseph', 'Jacques', 'M', '1993-07-08', 1, 'CIN', '3253457879', 'Trou du nord, rue cimetière #1', 'Gd Rue Champin', '+509 4073-6272', '2026-12-02 04:48:02', '2026-12-02 04:48:02'),
(4, 'Pierre', 'Josette', 'F', '1999-11-03', 1, 'CIN', '1223457069', 'Trou du nord', 'Trou du nord, En face l\'eglise catholique', '+509 4073-6271', '2026-12-02 04:51:07', '2026-12-02 04:51:07'),
(5, 'Martin', 'Antoine', 'M', '2000-05-09', 1, 'CIN', '1223467869', 'Caracol', '#12, Rue Lamarre, Caracol', '+509 3700-1451', '2026-12-02 23:09:58', '2026-12-02 23:09:58'),
(6, 'Antoine', 'Massillon', 'M', '1992-01-06', 1, 'CIN', '1664688696', 'Cap-Haïtien', 'Gd Rue Champin', '40560272', '2026-12-02 23:31:44', '2026-12-02 23:31:44');

-- --------------------------------------------------------

--
-- Table structure for table `piece_convictions`
--

DROP TABLE IF EXISTS `piece_convictions`;
CREATE TABLE IF NOT EXISTS `piece_convictions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `affaire_id` bigint UNSIGNED NOT NULL,
  `agent_saisie_id` bigint UNSIGNED NOT NULL,
  `code_scelle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `emplacement` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_saisie` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `piece_convictions_code_scelle_unique` (`code_scelle`),
  KEY `piece_convictions_affaire_id_foreign` (`affaire_id`),
  KEY `piece_convictions_agent_saisie_id_foreign` (`agent_saisie_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plaintes`
--

DROP TABLE IF EXISTS `plaintes`;
CREATE TABLE IF NOT EXISTS `plaintes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `numero_pv` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `policier_id` bigint UNSIGNED NOT NULL,
  `victime_id` bigint UNSIGNED NOT NULL,
  `date_depot` datetime NOT NULL,
  `date_faits` datetime NOT NULL,
  `lieu_faits` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nature_infraction` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` enum('BROUILLON','ENREGISTREE','EN_COURS_INSTRUCTION') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BROUILLON',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `plaintes_numero_pv_unique` (`numero_pv`),
  KEY `plaintes_policier_id_foreign` (`policier_id`),
  KEY `plaintes_victime_id_foreign` (`victime_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plaintes`
--

INSERT INTO `plaintes` (`id`, `numero_pv`, `policier_id`, `victime_id`, `date_depot`, `date_faits`, `lieu_faits`, `nature_infraction`, `description`, `statut`, `created_at`, `updated_at`) VALUES
(1, NULL, 4, 2, '2026-11-30 22:51:00', '2026-11-29 18:51:00', 'Carrefour trou du nord', 'Harcelement, violence verbale', 'Attouchements sur les fesses, Proferation de menaces: \"Map met main sou ou kanmenm\".', 'BROUILLON', '2026-12-02 04:55:52', '2026-12-02 04:55:52'),
(2, NULL, 2, 1, '2026-11-17 18:57:00', '2026-11-09 18:58:00', 'En face legliz katolik trou du nord', 'Vol', 'Vol a main armée, coups et blessures.', 'BROUILLON', '2026-12-02 04:59:38', '2026-12-02 04:59:38'),
(3, 'PV-2026-00001', 4, 3, '2026-11-17 19:00:00', '2026-11-15 19:04:00', 'Carrefour trou du nord', 'Escroquerie', 'Escroquerie sur les passagers, extorsion d\'argent.', 'EN_COURS_INSTRUCTION', '2026-12-02 05:02:38', '2026-12-02 05:22:31');

-- --------------------------------------------------------

--
-- Table structure for table `plainte_temoin`
--

DROP TABLE IF EXISTS `plainte_temoin`;
CREATE TABLE IF NOT EXISTS `plainte_temoin` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `plainte_id` bigint UNSIGNED NOT NULL,
  `personne_id` bigint UNSIGNED NOT NULL,
  `deposition` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `plainte_temoin_plainte_id_foreign` (`plainte_id`),
  KEY `plainte_temoin_personne_id_foreign` (`personne_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('rS5DL2DzriSneGJWXfamTSCNMEZO7EUGWOmOVWrx', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJPQjd3bm11TUFna3Bid2V5bjQwclM1RloySEdVNEtVazhBSjV4SlJFIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3BlcnNvbm5lcyIsInJvdXRlIjoicGVyc29ubmVzLmluZGV4In0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjU4NTY4MjM2M2UzNDZlMDY4MmFhMDZjYWFjNzc3YTA0YWEwMGVkZWU5YjdjOWU0MDViMTc0ZjQ2NWNiYTZiMWMifQ==', 1796236304),
('sllPLg3XkUNpolEprcl1HxlPkKhprInG9riXSHsc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJDeEtDeDNWM0RsdzNySlowUldDeHEyYXg2cTZsQm9uUFZJWEN3WWhTIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796171583);

-- --------------------------------------------------------

--
-- Table structure for table `transferts`
--

DROP TABLE IF EXISTS `transferts`;
CREATE TABLE IF NOT EXISTS `transferts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `numero_ordre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `garde_a_vue_id` bigint UNSIGNED NOT NULL,
  `vehicule_id` bigint UNSIGNED NOT NULL,
  `destination` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_heure_prevue` datetime NOT NULL,
  `statut` enum('PLANIFIE','EN_COURS','TERMINE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PLANIFIE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transferts_numero_ordre_unique` (`numero_ordre`),
  KEY `transferts_garde_a_vue_id_foreign` (`garde_a_vue_id`),
  KEY `transferts_vehicule_id_foreign` (`vehicule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Admin','Commissaire','Policier','Agent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Agent',
  `est_actif` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `email_verified_at`, `password`, `role`, `est_actif`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin@pnh.ht', NULL, '$2y$12$bKP95GZPe4XU2MjZSv4I3.GI.cjH/brmHmlGV2j/NkixlX2qHv03O', 'Admin', 1, NULL, '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(2, 'commissaire@pnh.ht', NULL, '$2y$12$bKP95GZPe4XU2MjZSv4I3.GI.cjH/brmHmlGV2j/NkixlX2qHv03O', 'Commissaire', 1, NULL, '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(3, 'policier@pnh.ht', NULL, '$2y$12$bKP95GZPe4XU2MjZSv4I3.GI.cjH/brmHmlGV2j/NkixlX2qHv03O', 'Policier', 1, NULL, '2026-12-02 00:48:46', '2026-12-02 00:48:46'),
(4, 'agent@pnh.ht', NULL, '$2y$12$bKP95GZPe4XU2MjZSv4I3.GI.cjH/brmHmlGV2j/NkixlX2qHv03O', 'Agent', 1, NULL, '2026-12-02 00:48:46', '2026-12-02 00:48:46');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `affaires`
--
ALTER TABLE `affaires`
  ADD CONSTRAINT `affaires_commissaire_id_foreign` FOREIGN KEY (`commissaire_id`) REFERENCES `personnels` (`id`),
  ADD CONSTRAINT `affaires_enqueteur_id_foreign` FOREIGN KEY (`enqueteur_id`) REFERENCES `personnels` (`id`);

--
-- Constraints for table `affaire_plainte`
--
ALTER TABLE `affaire_plainte`
  ADD CONSTRAINT `affaire_plainte_affaire_id_foreign` FOREIGN KEY (`affaire_id`) REFERENCES `affaires` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `affaire_plainte_plainte_id_foreign` FOREIGN KEY (`plainte_id`) REFERENCES `plaintes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `affectations`
--
ALTER TABLE `affectations`
  ADD CONSTRAINT `affectations_personnel_id_foreign` FOREIGN KEY (`personnel_id`) REFERENCES `personnels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attribution_equipements`
--
ALTER TABLE `attribution_equipements`
  ADD CONSTRAINT `attribution_equipements_equipement_id_foreign` FOREIGN KEY (`equipement_id`) REFERENCES `equipements` (`id`),
  ADD CONSTRAINT `attribution_equipements_personnel_id_foreign` FOREIGN KEY (`personnel_id`) REFERENCES `personnels` (`id`);

--
-- Constraints for table `auditions`
--
ALTER TABLE `auditions`
  ADD CONSTRAINT `auditions_affaire_id_foreign` FOREIGN KEY (`affaire_id`) REFERENCES `affaires` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `auditions_personne_id_foreign` FOREIGN KEY (`personne_id`) REFERENCES `personnes` (`id`),
  ADD CONSTRAINT `auditions_policier_id_foreign` FOREIGN KEY (`policier_id`) REFERENCES `personnels` (`id`);

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `avenant_plaintes`
--
ALTER TABLE `avenant_plaintes`
  ADD CONSTRAINT `avenant_plaintes_plainte_id_foreign` FOREIGN KEY (`plainte_id`) REFERENCES `plaintes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `avenant_plaintes_policier_id_foreign` FOREIGN KEY (`policier_id`) REFERENCES `personnels` (`id`);

--
-- Constraints for table `conges`
--
ALTER TABLE `conges`
  ADD CONSTRAINT `conges_personnel_id_foreign` FOREIGN KEY (`personnel_id`) REFERENCES `personnels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conges_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `personnels` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `equipement_patrouille`
--
ALTER TABLE `equipement_patrouille`
  ADD CONSTRAINT `equipement_patrouille_equipement_id_foreign` FOREIGN KEY (`equipement_id`) REFERENCES `equipements` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `equipement_patrouille_patrouille_id_foreign` FOREIGN KEY (`patrouille_id`) REFERENCES `patrouilles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `garde_a_vues`
--
ALTER TABLE `garde_a_vues`
  ADD CONSTRAINT `garde_a_vues_affaire_id_foreign` FOREIGN KEY (`affaire_id`) REFERENCES `affaires` (`id`),
  ADD CONSTRAINT `garde_a_vues_policier_id_foreign` FOREIGN KEY (`policier_id`) REFERENCES `personnels` (`id`),
  ADD CONSTRAINT `garde_a_vues_suspect_id_foreign` FOREIGN KEY (`suspect_id`) REFERENCES `personnes` (`id`);

--
-- Constraints for table `patrouilles`
--
ALTER TABLE `patrouilles`
  ADD CONSTRAINT `patrouilles_commissaire_id_foreign` FOREIGN KEY (`commissaire_id`) REFERENCES `personnels` (`id`);

--
-- Constraints for table `patrouille_personnel`
--
ALTER TABLE `patrouille_personnel`
  ADD CONSTRAINT `patrouille_personnel_patrouille_id_foreign` FOREIGN KEY (`patrouille_id`) REFERENCES `patrouilles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patrouille_personnel_personnel_id_foreign` FOREIGN KEY (`personnel_id`) REFERENCES `personnels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `personnels`
--
ALTER TABLE `personnels`
  ADD CONSTRAINT `personnels_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `personnel_transfert`
--
ALTER TABLE `personnel_transfert`
  ADD CONSTRAINT `personnel_transfert_personnel_id_foreign` FOREIGN KEY (`personnel_id`) REFERENCES `personnels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `personnel_transfert_transfert_id_foreign` FOREIGN KEY (`transfert_id`) REFERENCES `transferts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `piece_convictions`
--
ALTER TABLE `piece_convictions`
  ADD CONSTRAINT `piece_convictions_affaire_id_foreign` FOREIGN KEY (`affaire_id`) REFERENCES `affaires` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `piece_convictions_agent_saisie_id_foreign` FOREIGN KEY (`agent_saisie_id`) REFERENCES `personnels` (`id`);

--
-- Constraints for table `plaintes`
--
ALTER TABLE `plaintes`
  ADD CONSTRAINT `plaintes_policier_id_foreign` FOREIGN KEY (`policier_id`) REFERENCES `personnels` (`id`),
  ADD CONSTRAINT `plaintes_victime_id_foreign` FOREIGN KEY (`victime_id`) REFERENCES `personnes` (`id`);

--
-- Constraints for table `plainte_temoin`
--
ALTER TABLE `plainte_temoin`
  ADD CONSTRAINT `plainte_temoin_personne_id_foreign` FOREIGN KEY (`personne_id`) REFERENCES `personnes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `plainte_temoin_plainte_id_foreign` FOREIGN KEY (`plainte_id`) REFERENCES `plaintes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transferts`
--
ALTER TABLE `transferts`
  ADD CONSTRAINT `transferts_garde_a_vue_id_foreign` FOREIGN KEY (`garde_a_vue_id`) REFERENCES `garde_a_vues` (`id`),
  ADD CONSTRAINT `transferts_vehicule_id_foreign` FOREIGN KEY (`vehicule_id`) REFERENCES `equipements` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
