-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 22 déc. 2026 à 20:00
-- Version du serveur : 8.0.45
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `bibliothèque`
--

-- --------------------------------------------------------

--
-- Structure de la table `abonne`
--

CREATE TABLE `abonne` (
  `Nom` varchar(50) NOT NULL,
  `Prenom` varchar(50) NOT NULL,
  `Adresse` text NOT NULL,
  `Tel` text NOT NULL,
  `Code` int NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='remplir ce tableau:';

--
-- Déchargement des données de la table `abonne`
--

INSERT INTO `abonne` (`Nom`, `Prenom`, `Adresse`, `Tel`, `Code`, `username`, `password`) VALUES
('Sehil', 'Fatma', 'chlef ain_meran', '0669419880', 1, 'fatma_123', '1122'),
('sehil', 'mirale', 'chlef ain_meran', '0667985412', 3, 'mirale_777', '1234'),
('Bouriache', 'Mohammed', 'Chlef', '0576889045', 4, 'mohammed_333', '0001'),
('samet', 'safaa', 'oulad faress', '0645879906', 5, 'safaa_222', '$2y$10$OPFM/63mQnXfdfqvgzn3xuK/kKLOQmQznTDsmQAZ.w6MrzFPAkf4m'),
('sehil', 'manar', 'Chlef', '0566789013', 7, 'manar_12', '$2y$10$yZ6CeqZMFO/S6TWqWKKPj.QC5cWIp6yPBRE0zLko8AJvzgeuTu38e');

-- --------------------------------------------------------

--
-- Structure de la table `livre`
--

CREATE TABLE `livre` (
  `Id` int NOT NULL,
  `Titre` varchar(100) DEFAULT NULL,
  `Auteur` varchar(100) DEFAULT NULL,
  `Annee` int DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `Cote` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `livre`
--

INSERT INTO `livre` (`Id`, `Titre`, `Auteur`, `Annee`, `image`, `Cote`) VALUES
(1, 'Introduction to Algorithms', 'Thomas H.Cormen', 2009, 'book1.jpg', 'L001'),
(2, 'Clean Code', 'Robert C.Martin', 2008, 'book2.jpg', 'L002'),
(3, 'The Pragmatic Programmer', 'Andrew Hunt', 1999, 'book3.jpg', 'L003'),
(4, 'Artificial Intelligence: A Modern Approach', 'Stuart Russel', 2010, 'book4.jpg', 'L004'),
(5, 'Computer Networks', 'Andraw S.Tanenbaum', 2011, 'book5.jpg', 'L005'),
(6, 'Operating System Concepts', 'Abraham Silberschatz', 2018, 'book6.jpg', 'L006'),
(7, 'Data Structures and Algorithms in Java', 'Robert Lafore', 2002, 'book7.jpg', 'L007'),
(8, 'Deep Learning', 'Ian Goodfellow', 2016, 'book8.jpg', 'L008'),
(9, 'The C Programming Language', 'Brain W.Kernighan', 1998, 'book9.jpg', 'L009'),
(10, 'Introduction of the Theory of Computation', 'Michael Sipser', 2012, 'book10.jpg', 'L0010');

-- --------------------------------------------------------

--
-- Structure de la table `pret`
--

CREATE TABLE `pret` (
  `Cote` varchar(50) NOT NULL,
  `Code` int NOT NULL,
  `Date_pret` date NOT NULL,
  `Date_retour` date NOT NULL,
  `Code_abonne` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `pret`
--

INSERT INTO `pret` (`Cote`, `Code`, `Date_pret`, `Date_retour`, `Code_abonne`) VALUES
('L001', 1, '2026-05-05', '2026-06-01', 1),
('L002', 2, '2026-05-08', '2026-05-16', 4),
('L001', 6, '2026-05-08', '2026-05-16', 5),
('L0013', 7, '2026-05-11', '2026-05-17', 7);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `abonne`
--
ALTER TABLE `abonne`
  ADD PRIMARY KEY (`Code`),
  ADD UNIQUE KEY `nom_utilisateur` (`username`);

--
-- Index pour la table `livre`
--
ALTER TABLE `livre`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Cote` (`Cote`);

--
-- Index pour la table `pret`
--
ALTER TABLE `pret`
  ADD PRIMARY KEY (`Code`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `abonne`
--
ALTER TABLE `abonne`
  MODIFY `Code` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `livre`
--
ALTER TABLE `livre`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `pret`
--
ALTER TABLE `pret`
  MODIFY `Code` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
