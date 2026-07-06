# Tables Galeries - SQL de Création

Les tables suivantes doivent être exécutées dans la base `db_eicg` pour gérer les galeries photos et vidéos.

## Table galeries

```sql
-- --------------------------------------------------------
-- Structure de la table `galeries`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `galeries`;
CREATE TABLE IF NOT EXISTS `galeries` (
  `id_galerie` int NOT NULL AUTO_INCREMENT,
  `code_galerie` varchar(50) NOT NULL,
  `type_galerie` enum('photo','video') NOT NULL,
  `titre_galerie` varchar(255) NOT NULL,
  `description_galerie` text,
  `date_galerie` datetime DEFAULT NULL,
  `statut_galerie` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `etablissement_code` varchar(50) NOT NULL DEFAULT 'EICG001',
  `user_code` varchar(50) DEFAULT NULL,
  `created_at_galerie` datetime NOT NULL,
  `updated_at_galerie` datetime DEFAULT NULL,
  PRIMARY KEY (`id_galerie`),
  UNIQUE KEY `code_galerie` (`code_galerie`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
```

## Table galerie_medias

```sql
-- --------------------------------------------------------
-- Structure de la table `galerie_medias`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `galerie_medias`;
CREATE TABLE IF NOT EXISTS `galerie_medias` (
  `id_media` int NOT NULL AUTO_INCREMENT,
  `code_media` varchar(50) NOT NULL,
  `galerie_code` varchar(50) NOT NULL,
  `titre_media` varchar(255) DEFAULT NULL,
  `description_media` text,
  `fichier_media` varchar(255) NOT NULL,
  `type_media` enum('photo','video') NOT NULL,
  `date_media` datetime DEFAULT NULL,
  `statut_media` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at_media` datetime NOT NULL,
  `updated_at_media` datetime DEFAULT NULL,
  PRIMARY KEY (`id_media`),
  UNIQUE KEY `code_media` (`code_media`),
  KEY `galerie_code` (`galerie_code`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
```

## Index pour la clé étrangère

```sql
ALTER TABLE `galerie_medias`
  ADD CONSTRAINT `galerie_medias_ibfk_1` FOREIGN KEY (`galerie_code`) REFERENCES `galeries` (`code_galerie`) ON DELETE CASCADE;
```

<!-- inscription_code dans paiements -->