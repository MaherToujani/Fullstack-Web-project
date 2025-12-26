
CREATE DATABASE IF NOT EXISTS `helphub` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `helphub`;

CREATE TABLE `donateur` (
  `id_donateur` int(11) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL, 
  `CIN` varchar(10) NOT NULL,
  `pseudo` varchar(30) NOT NULL, 
  `pwrd` varchar(255) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `donateur_projet` (
  `id` int(11) NOT NULL, 
  `id_projet` int(11) NOT NULL,
  `id_donateur` int(11) NOT NULL,
  `montant_participation` float NOT NULL,
  `date_participation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `projet` (
  `id_projet` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL, 
  `date_limite` date NOT NULL,
  `montant_total_a_collecter` double NOT NULL,
  `montant_total_collecte` double NOT NULL DEFAULT 0,
  `id_responsable_association` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `responsable_association` (
  `id_reponsable` int(11) NOT NULL, 
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `CIN` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `nom_association` varchar(50) NOT NULL, 
  `adresse_association` varchar(100) NOT NULL, 
  `matricule_fiscal` varchar(20) NOT NULL,
  `logo` varchar(255) DEFAULT NULL, 
  `pseudo` varchar(30) NOT NULL,
  `pwrd` varchar(255) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


ALTER TABLE `donateur`
  ADD PRIMARY KEY (`id_donateur`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `CIN` (`CIN`),
  ADD UNIQUE KEY `pseudo` (`pseudo`);


ALTER TABLE `donateur_projet`
  ADD PRIMARY KEY (`id`), 
  ADD KEY `id_projet` (`id_projet`),
  ADD KEY `id_donateur` (`id_donateur`);


ALTER TABLE `projet`
  ADD PRIMARY KEY (`id_projet`),
  ADD KEY `id_responsable_association` (`id_responsable_association`);


ALTER TABLE `responsable_association`
  ADD PRIMARY KEY (`id_reponsable`), 
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `CIN` (`CIN`),
  ADD UNIQUE KEY `matricule_fiscal` (`matricule_fiscal`),
  ADD UNIQUE KEY `pseudo` (`pseudo`);


ALTER TABLE `donateur`
  MODIFY `id_donateur` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `donateur_projet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `projet`
  MODIFY `id_projet` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `responsable_association`
  MODIFY `id_reponsable` int(11) NOT NULL AUTO_INCREMENT; 

ALTER TABLE `donateur_projet`
  ADD CONSTRAINT `donateur_projet_ibfk_1` FOREIGN KEY (`id_projet`) REFERENCES `projet` (`id_projet`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `donateur_projet_ibfk_2` FOREIGN KEY (`id_donateur`) REFERENCES `donateur` (`id_donateur`) ON DELETE CASCADE ON UPDATE CASCADE;


ALTER TABLE `projet`
  ADD CONSTRAINT `projet_ibfk_1` FOREIGN KEY (`id_responsable_association`) REFERENCES `responsable_association` (`id_reponsable`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;
