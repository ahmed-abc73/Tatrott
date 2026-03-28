-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : dim. 14 déc. 2025 à 17:01
-- Version du serveur : 5.7.24
-- Version de PHP : 8.3.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `tatrott`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `id_art` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL,
  `prix` float DEFAULT NULL,
  `url_photo` varchar(255) DEFAULT NULL,
  `description` text,
  `stock` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id_art`, `nom`, `quantite`, `prix`, `url_photo`, `description`, `stock`) VALUES
(1666, 'Segway F2 Pro E', 63, 449, 'articles/trottSEGWAY1.webp', 'Trottinette électrique SEGWAY F2 Pro E. Puissante et confortable.', 66),
(1667, 'Xiaomi Scooter 4', 0, 409.99, 'articles/trottXIAOMI1.webp', 'Trottinette électrique XIAOMI Scooter 4. Légère et pratique.', 0),
(1668, 'Ninebot MAX G30', 0, 699.99, 'articles/trottNinebotG30Max.jpg', 'Trottinette électrique robuste avec grande autonomie (65 km).', 0),
(1671, 'Ninebot D38E', 29, 529.99, 'articles/Ninebot D38E.webp', 'Trottinette fiable avec 38 km d’autonomie et excellent confort.', 30),
(1672, 'Xiaomi Electric Scooter 3 Lite', 40, 299.99, 'articles/Xiaomi Electric Scooter 3 Lite.webp', 'Modèle léger et abordable, idéal pour les déplacements urbains.', 40),
(1673, 'Speedway Léger', 15, 699.99, 'articles/Speedway Leger.webp', 'Trottinette puissante et légère, adaptée aux longs trajets.', 15),
(1674, 'Pure Advance Flex', 0, 799.99, 'articles/Pure Advance Flex.webp', 'Trottinette premium avec un système de pliage innovant.', 20),
(1675, 'Dualtron Mini Special', 6, 1099.99, 'articles/Dualtron Mini Special.webp', 'Version améliorée de la Dualtron Mini avec meilleures performances.', 9),
(1676, 'Segway F2 Plus', 0, 499.99, 'articles/Segway F2 Plus.webp', 'Version améliorée de la F2, plus confortable et plus durable.', 25),
(1677, 'Xiaomi Scooter 4 Ultra', 17, 999.99, 'articles/Xiaomi Scooter 4 Ultra.webp', 'Version haut de gamme, grande autonomie et puissance renforcée.', 17),
(1678, 'Ninebot Max G2', 22, 899.99, 'articles/NineBot Max G2.webp', 'Nouvelle génération du modèle G30, encore plus performant.', 22);

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id_client` int(11) NOT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `adresse` text,
  `numero` int(11) DEFAULT NULL,
  `mail` varchar(100) DEFAULT NULL,
  `mdp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `adresse`, `numero`, `mail`, `mdp`) VALUES
(1, 'aaa', 'bejedeef', '12 rue de gotham', 98099656, 'z&dadad@hotmail.fr', 'AAA'),
(3, 'lous', 'mad', '12 rue abcd', 125348792, 'RR@icloud.com', '1234'),
(4, 'illi', 'bk', '15 av de ww', 65539829, 'ww@yahoo.fr', '12345'),
(5, 'moutcha', 'lydia', '120 rue bonbons', 1111111111, 'lydia@test.com', '12345'),
(6, 'ahm', 'ill', '', 12534833, 'mmlp@yahoo.com', ''),
(7, 'ahmed', 'ill', '12 av de la palestine ', 12534822, 'mmmmlp@yahoo.com', ''),
(8, 'alex ', 'peirrera', '1 rue bosquet', 12322123, 'alpex@gmail.fr', '$2y$10$Vsq4i89wLpOdPJjLvEAub.xV5CoGcR/JTfTkBoCGtWvzQ3E81tpXq'),
(9, 'hamzat', 'chimaev', '16 av la gl du loup', 0, 'hamche@icloud.fr', '$2y$10$0JBtdfyyUuM0Fy.ONfIJGufFEYRRkMm9yFL8YiLo.Ax.AXEWit/ZS'),
(10, NULL, NULL, NULL, NULL, NULL, '$2y$10$L4Ie5vQ/XzEaxEVzebT2sOmUu5ThYa66MEzHBOiH2LgzStDPve6dG'),
(11, NULL, NULL, NULL, NULL, NULL, '$2y$10$3tPBIfHxmUz9bkhPOXz8Pu0.0HJQHbAh7p.tE6AsucDjje4mWfriu'),
(12, NULL, NULL, NULL, NULL, NULL, '$2y$10$bUGI1qyzeCRyFFNnO00QcebuK/QzfG14LDIH3NZ4IwS6/4MIm9VOu'),
(13, 'EEE', 'AAAA', 'HAILJM?A', 1691891000, 'EEE@yahoo.com', '$2y$10$1NjzPwObUrPgErMXX2bS/usRU7NZKhqwwn0.9VUYdPO4SrRcbJc2q'),
(14, 'bk', 'illi', '12 rue du parking', 666666667, 'bk4real@hotmail.fr', '$2y$10$gtzgaaLY1EothB.NCl4P3uKp/zgnp0gznsu0jCTQn2Tz5t7JAfwRa'),
(15, 'AAA', 'BBB', '32FVHBNLK', 666666667, 'ABB@gmail.com', '$2y$10$HMMTqX8DRkI.pEwVeoZfF.XziovHXMqgT19ubOPJ2S53/sW4Wo/6K'),
(16, 'EEE', 'RRR', '12 zk:adjadj;', 66666666, 'aze@gmail.fr', '$2y$10$iRSM3JkAoaY.4TNRBZkH4uDv9aDWWlGQSxuboJCv7IkKmK6ed4sVq'),
(17, 'ah', 'AA', '12N?N/.', 666666, 'bb@gmail.com', '$2y$10$D3JWTGxPINDYfFyh62d0Zu.a1p41esXNnQBFrEa/5/2rg3s8dgclq'),
(18, 'jiji', 'jiji', '13 rue de marseille ', 6666666, 'akh7@gmail.com', '$2y$10$vkx98rTtLSIeNuwAKsOq3ORdiV66TE.V7owVAnpmuashm1cFxBnyq'),
(19, 'Bekakria', 'ahmed', '12 rue ', 67777777, 'abk@gmail.com', '$2y$10$56vW6TRldjiI0znve0Q9Vetj96uVPGgke/N/xhu0/kiOoP1ny/j2C'),
(20, 'ahmed', 'bekakria', '12 rue de gotham', 65555555, 'abk@hotmail.fr', '$2y$10$BIYOSWjCcEiD0xbjuBbf3..vjV5Pc/9mCmoaVKxbeCqm.OyjXfVsC'),
(21, 'Bekakria', 'ahmed', '12 rue mmlp', 66666666, 'abkk@yahoo.fr', '$2y$10$wo5WxIFJVhBqDAyXD/.zLu/Mi/ndShuwTaotrOPV3AMzFZhMzVAF.');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id_commande` int(11) NOT NULL,
  `id_art` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `envoi` tinyint(1) DEFAULT '0',
  `date_commande` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id_commande`, `id_art`, `id_client`, `quantite`, `envoi`, `date_commande`) VALUES
(1, 1668, 5, 1, 0, '2025-12-02 22:43:56'),
(2, 1666, 5, 1, 0, '2025-12-02 22:43:56'),
(3, 1666, 5, 2, 1, '2025-12-02 22:43:56'),
(4, 1666, 5, 1, 1, '2025-12-02 22:43:56'),
(5, 1666, 5, 80, 1, '2025-12-02 22:43:56'),
(6, 1668, 5, 1, 1, '2025-12-02 22:43:56'),
(7, 1666, 5, 1, 1, '2025-12-02 22:43:56'),
(8, 1666, 5, 4, 1, '2025-12-02 22:43:56'),
(9, 1666, 5, 4, 1, '2025-12-02 22:43:56'),
(10, 1668, 5, 6, 1, '2025-12-02 22:43:56'),
(11, 1666, 5, 2, 1, '2025-12-02 22:43:56'),
(12, 1668, 5, 14, 0, '2025-12-02 22:43:56'),
(13, 1677, 5, 1, 0, '2025-12-02 22:43:56'),
(14, 1675, 5, 1, 0, '2025-12-04 18:56:30'),
(15, 1673, 5, 2, 0, '2025-12-04 19:40:29'),
(16, 1666, 16, 3, 0, '2025-12-14 11:51:16'),
(17, 1671, 16, 1, 0, '2025-12-14 11:51:16'),
(18, 1675, 16, 3, 1, '2025-12-14 16:47:45'),
(19, 1674, 19, 20, 0, '2025-12-14 17:38:59'),
(20, 1676, 21, 25, 0, '2025-12-14 17:49:38');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `content` varchar(256) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `user_name`, `content`, `created_at`) VALUES
(17, 21, 'ahmed', 'bonjour', '2025-12-14 17:50:22'),
(18, 18, 'jiji', 'bonjour monsieur', '2025-12-14 17:50:34');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id_art`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_client`),
  ADD UNIQUE KEY `unique_mail` (`mail`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `id_art` (`id_art`),
  ADD KEY `id_client` (`id_client`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_at` (`created_at`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id_commande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`id_art`) REFERENCES `articles` (`id_art`),
  ADD CONSTRAINT `commandes_ibfk_2` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
