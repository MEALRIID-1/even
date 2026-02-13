-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 04 avr. 2025 à 21:03
-- Version du serveur : 10.4.27-MariaDB
-- Version de PHP : 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `event`
--

-- --------------------------------------------------------

--
-- Structure de la table `billetterie`
--

CREATE TABLE `billetterie` (
  `id` int(11) NOT NULL,
  `evenement_id` int(11) NOT NULL,
  `nom_billetterie` varchar(255) NOT NULL,
  `description_billetterie` text DEFAULT NULL,
  `type_billet` enum('standard','vip','premium','gratuit','autre') NOT NULL,
  `prix_billet` decimal(10,2) NOT NULL,
  `nombre_billets_disponibles` int(11) NOT NULL,
  `date_debut_vente` date NOT NULL,
  `heure_debut_vente` time NOT NULL,
  `date_fin_vente` date DEFAULT NULL,
  `heure_fin_vente` time DEFAULT NULL,
  `limite_billets_par_personne` int(11) DEFAULT 0,
  `conditions_particulieres` text DEFAULT NULL,
  `statut_billetterie` enum('active','inactive','terminee') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `billetterie`
--

INSERT INTO `billetterie` (`id`, `evenement_id`, `nom_billetterie`, `description_billetterie`, `type_billet`, `prix_billet`, `nombre_billets_disponibles`, `date_debut_vente`, `heure_debut_vente`, `date_fin_vente`, `heure_fin_vente`, `limite_billets_par_personne`, `conditions_particulieres`, `statut_billetterie`, `created_at`, `updated_at`) VALUES
(3, 27, 'pass VIP', 'promotion', 'vip', '2000.00', 200, '2025-05-28', '08:30:00', '2025-05-29', '20:30:00', 0, 'blanc/noir', 'active', '2025-03-27 13:57:21', '2025-04-03 11:10:55'),
(4, 26, 'pass VIP', 'promotion', 'vip', '2000.00', 200, '2025-05-28', '08:30:00', '2025-05-29', '20:30:00', 1, 'blanc/noir', 'active', '2025-03-27 14:24:44', '2025-04-03 11:09:51'),
(5, 26, 'billets standard', 'promotion', 'standard', '2000.00', 200, '2025-05-28', '08:30:00', '2025-05-29', '20:30:00', 0, 'blanc/noir', 'active', '2025-03-27 14:36:57', '2025-03-27 15:06:44'),
(6, 27, 'billet standard', 'promotion', 'standard', '2000.00', 200, '2025-05-28', '08:30:00', '2025-05-29', '20:30:00', 0, 'blanc/noir', 'active', '2025-03-27 14:39:33', '2025-03-27 14:39:33');

-- --------------------------------------------------------

--
-- Structure de la table `evenements`
--

CREATE TABLE `evenements` (
  `id` int(11) NOT NULL,
  `nom_evenement` varchar(255) NOT NULL,
  `description_evenement` text NOT NULL,
  `categorie_evenement` enum('mariage','bapteme','anniversaire','festival','conference','concert','reunion','competition') NOT NULL,
  `date_debut` date NOT NULL,
  `heure_debut` time NOT NULL,
  `date_fin` date DEFAULT NULL,
  `heure_fin` time DEFAULT NULL,
  `lieu_evenement` varchar(255) NOT NULL,
  `adresse_evenement` varchar(255) NOT NULL,
  `ville_evenement` varchar(100) NOT NULL,
  `image_evenement` varchar(255) DEFAULT NULL,
  `nombre_places_max` int(11) DEFAULT 0,
  `prix_place` decimal(10,2) DEFAULT 0.00,
  `organisateur_evenement` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `url_site_web` varchar(255) DEFAULT NULL,
  `visibilite` enum('public','prive') NOT NULL,
  `statut_evenement` enum('planifie','confirme','annule','termine') NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `evenements`
--

INSERT INTO `evenements` (`id`, `nom_evenement`, `description_evenement`, `categorie_evenement`, `date_debut`, `heure_debut`, `date_fin`, `heure_fin`, `lieu_evenement`, `adresse_evenement`, `ville_evenement`, `image_evenement`, `nombre_places_max`, `prix_place`, `organisateur_evenement`, `contact`, `url_site_web`, `visibilite`, `statut_evenement`, `date_creation`) VALUES
(26, 'Firsty', 'celebration', 'festival', '2025-05-20', '08:30:00', '2025-05-20', '18:30:00', ' Akwa', 'salle de fete', 'Douala', '20250325191346.png', 20, '2000.00', 'Idriss', '65896523', 'www.segeli.com', 'public', 'planifie', '2025-03-25 18:13:46'),
(27, 'match de gala', ' match', 'competition', '2023-05-20', '05:20:00', '2023-05-20', '18:30:00', 'bependa', 'opnisport', 'Douala', '20250327074749.png', 10, '2000.00', 'Idriss', '65896523', 'www.segeli.com', 'public', 'planifie', '2025-03-27 06:47:49'),
(28, 'Nation unie', 'celebration a l\'ocasion des femmes de la nations', 'festival', '2025-04-02', '08:30:00', '2025-04-02', '22:30:00', ' Akwa', 'salle de fete', 'Douala', '20250331115157.jpg', 10000, '5000.00', 'Idriss', '657091022', 'www.segeli.com', 'public', 'planifie', '2025-03-31 10:51:57'),
(29, 'Tournoi Sportif ', 'match retour pour la poule A', 'competition', '2025-05-20', '15:00:00', '2025-05-20', '22:30:00', 'Place beauvu', 'BP203 ST.THOMAS', 'paris', '20250331120547.jpg', 10000, '5000.00', 'Rivaldo', '658965233', 'www.segeli.com', 'public', 'planifie', '2025-03-31 11:05:47'),
(30, 'GOD PLAN', 'un evenement vous permettant de vous mettre en relation avec dieu', 'conference', '2025-04-02', '07:00:00', '2025-04-02', '18:30:00', 'bependa', 'opnisport', 'Douala', '20250331121429.jpg', 10000, '10000.00', 'Idriss', '657091022', NULL, 'public', 'planifie', '2025-03-31 11:14:29'),
(31, 'IDRISS BIRTHDAY\'S', 'fete en l\'occasion de met 24 ans ', 'anniversaire', '2001-01-03', '17:00:00', '2025-03-04', '03:00:00', ' Akwa', ' face college king', 'Douala', '20250331121855.jpg', 500, '3000.00', 'Idriss', '658965233', NULL, 'prive', 'confirme', '2025-03-31 11:18:55'),
(32, 'Comment investir', 'donner aux personnes le savoir sur comment investir', 'reunion', '2025-04-05', '17:00:00', '2025-04-05', '21:30:00', ' Akwa', 'college king', 'Douala', '20250331122231.jpg', 500, '10000.00', 'Rivaldo', '652366552', NULL, 'public', 'planifie', '2025-03-31 11:22:31');

-- --------------------------------------------------------

--
-- Structure de la table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `login`
--

INSERT INTO `login` (`id`, `firstname`, `lastname`, `phone`, `email`, `password`, `gender`, `created_at`) VALUES
(1, 'idriss', 'mess', '65896523', 'alibaba12@gmail.com', '$2y$10$ugWHg3Q0WEE5Qlf.DeyZsur.csp4MnxuFgCH53.JjT16oEcA4ONcm', 'male', '2025-03-28 11:54:04'),
(2, 'rivaldo', 'alimeta', '658965233', 'alibaba13@gmail.com', '$2y$10$y4OUbMRZec3vprYux3DcfuLLebFtp2LB2cACgg8BJbQTZIQzkthYy', 'male', '2025-03-28 13:18:46'),
(3, 'jean', 'dupont', '658233669', 'jean32@gmail.com', '$2y$10$esVZdpxa3.gdWx8zl9x1zOP2SJ30/LVq5MyJVD0JiH.h4HHwazo/a', 'female', '2025-03-28 13:20:15'),
(4, 'rivaldo', 'alimeta', '657091022', 'hackpseudo84@gmail.com', '$2y$10$lioauTFy2aIW8j6mGt1kxeq6qhAQgDduNt.U2GRuxKHrErrZL4TEi', 'male', '2025-04-01 00:55:12'),
(5, 'nadia', 'sonfack', '699866672', 'nadiasonfack@gmail.com', '$2y$10$GpFdvCen6TLicHuP.6ZmxugCNVBdZjufF8/MIWITZ2Sc0eYp1ekim', 'female', '2025-04-01 07:53:13');

-- --------------------------------------------------------

--
-- Structure de la table `organisateurs`
--

CREATE TABLE `organisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `statut_organizer` enum('admin','create event','manage event') NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `organisateurs`
--

INSERT INTO `organisateurs` (`id`, `nom`, `prenom`, `email`, `telephone`, `date_naissance`, `username`, `statut_organizer`, `password`, `created_at`, `updated_at`) VALUES
(1, 'MESS ALIMETA', 'Rivaldo Idriss', 'alibaba12@gmail.com', '6523696325', '2004-03-02', 'Hack', 'admin', '$2y$10$SESl9dgR4S3/FcN2hN33m.1sEaBxIY8MRzEGIgVT2.LSKeHlFdD5.', '2025-03-27 16:04:16', '2025-04-04 19:44:06'),
(2, 'jean', 'david', 'wakamloic@gmail.com', '6553696325', '2000-12-05', 'rivaldo', 'create event', '$2y$10$X1CvgtbMIhhFvytdKNuMQenXOhXjAsElC3MDqSPnRCycrkRTQMElW', '2025-03-28 06:50:00', '2025-03-28 06:56:51');

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

CREATE TABLE `paiement` (
  `id` int(11) NOT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nombre_places` int(11) DEFAULT NULL,
  `mode_paiement` varchar(50) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `date_paiement` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `paiement`
--

INSERT INTO `paiement` (`id`, `prenom`, `nom`, `email`, `nombre_places`, `mode_paiement`, `total`, `date_paiement`) VALUES
(1, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '117.58', '2025-04-04 04:29:17'),
(2, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '117.58', '2025-04-04 04:30:56'),
(3, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '117.58', '2025-04-04 04:32:12'),
(4, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '117.58', '2025-04-04 04:32:14'),
(5, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 04:44:38'),
(6, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:03:27'),
(7, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:46'),
(8, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:49'),
(9, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:50'),
(10, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:51'),
(11, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:52'),
(12, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:53'),
(13, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:54'),
(14, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:55'),
(15, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:56'),
(16, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:14:56'),
(17, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:16:18'),
(18, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:16:19'),
(19, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:16:20'),
(20, 'idriss', 'Mess', 'hackpseudo84@gmail.com', 1, NULL, '200.00', '2025-04-04 05:16:21'),
(21, 'dupond', 'baki', 'messidriss94@gmail.com', 5, 'orangeMoney', '25100.00', '2025-04-04 11:52:11'),
(22, 'dupond', 'baki', 'messidriss94@gmail.com', 5, 'orangeMoney', '25100.00', '2025-04-04 11:56:30'),
(23, 'dupond', 'baki', 'messidriss94@gmail.com', 5, 'orangeMoney', '25100.00', '2025-04-04 13:36:10'),
(24, 'dupond', 'baki', 'messidriss94@gmail.com', 5, 'orangeMoney', '25100.00', '2025-04-04 15:56:14'),
(25, 'dupond', 'baki', 'messidriss94@gmail.com', 5, 'orangeMoney', '25100.00', '2025-04-04 16:53:05'),
(26, 'dupond', 'baki', 'messidriss94@gmail.com', 5, 'orangeMoney', '25100.00', '2025-04-04 16:55:04'),
(27, 'dupond', 'baki', 'messidriss94@gmail.com', 5, 'orangeMoney', '25100.00', '2025-04-04 17:04:01'),
(28, 'cedrick', 'tepa', 'teppaxavi@gmail.com', 3, 'mobileMoney', '15100.00', '2025-04-04 17:13:49'),
(29, 'kessy', 'bijou', 'wakamloic@gmail.com', 5, 'paypal', '10100.00', '2025-04-04 18:49:50');

-- --------------------------------------------------------

--
-- Structure de la table `participants`
--

CREATE TABLE `participants` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `evenement_id` int(11) NOT NULL,
  `statut_participant` enum('inscrit','présent','absent') NOT NULL DEFAULT 'inscrit',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `type` enum('revenu','depense') NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `mode_paiement` varchar(50) NOT NULL,
  `date_transaction` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `transactions`
--

INSERT INTO `transactions` (`id`, `type`, `montant`, `mode_paiement`, `date_transaction`) VALUES
(1, 'revenu', '20000.00', 'CB', '2025-03-29 18:42:23'),
(2, 'depense', '5000.00', 'Espèces', '2025-03-29 18:44:26'),
(3, 'revenu', '5000000.00', 'PayPal', '2025-03-29 18:50:59'),
(4, 'revenu', '20000.00', 'Virement', '2025-03-30 01:43:09'),
(5, 'depense', '6000000.00', 'CB', '2025-03-30 01:44:51'),
(6, 'revenu', '200.00', 'CB', '2025-03-30 02:08:01'),
(7, 'depense', '200000.00', 'PayPal', '2025-03-30 04:13:52'),
(8, 'revenu', '500000.00', 'CB', '2025-03-30 04:34:26'),
(9, 'depense', '300000.00', 'Espèces', '2025-03-30 05:30:03');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `lastName` varchar(100) DEFAULT NULL,
  `firstName` varchar(100) DEFAULT NULL,
  `phone1` varchar(20) DEFAULT NULL,
  `phone2` varchar(20) DEFAULT NULL,
  `job` varchar(100) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `webSite` varchar(255) DEFAULT NULL,
  `adress1` varchar(255) DEFAULT NULL,
  `adress2` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `CodePostal` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `photo`, `lastName`, `firstName`, `phone1`, `phone2`, `job`, `company`, `webSite`, `adress1`, `adress2`, `city`, `country`, `CodePostal`) VALUES
(1, '../../../images/uploads/user/user_1.png', 'Mess', 'idriss', '657091022', '', 'manager', 'segeli sarl', 'www.segeli.com', 'bonaberie', '', 'douala', 'cameroun', '0000');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `billetterie`
--
ALTER TABLE `billetterie`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evenement_id` (`evenement_id`);

--
-- Index pour la table `evenements`
--
ALTER TABLE `evenements`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `organisateurs`
--
ALTER TABLE `organisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Index pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `evenement_id` (`evenement_id`);

--
-- Index pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `billetterie`
--
ALTER TABLE `billetterie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `evenements`
--
ALTER TABLE `evenements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `organisateurs`
--
ALTER TABLE `organisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `paiement`
--
ALTER TABLE `paiement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT pour la table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `billetterie`
--
ALTER TABLE `billetterie`
  ADD CONSTRAINT `billetterie_ibfk_1` FOREIGN KEY (`evenement_id`) REFERENCES `evenements` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_ibfk_1` FOREIGN KEY (`evenement_id`) REFERENCES `evenements` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
