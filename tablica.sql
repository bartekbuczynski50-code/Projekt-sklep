CREATE TABLE IF NOT EXISTS `produkty` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tytul` VARCHAR(255) NOT NULL,
  `cena` DECIMAL(10,2) NOT NULL,
  `obrazek` VARCHAR(255) NOT NULL,
  `platforma` VARCHAR(50) NOT NULL,
  `gatunek` VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `newsletter` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `data_zapisu` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

TRUNCATE TABLE `produkty`;

INSERT INTO `produkty` (`id`, `tytul`, `cena`, `obrazek`, `platforma`, `gatunek`) VALUES
(1, 'Cyber Quest', 129.00, 'cyber-quest.png', 'PC', 'RPG'),
(2, 'Racing X', 119.00, 'racing-x.png', 'PS5', 'Wyścigi'),
(3, 'Battle Arena', 139.00, 'battle-arena.png', 'Xbox Series X', 'Akcja'),
(4, 'Mystic World', 109.00, 'mystic-world.png', 'PC', 'RPG'),
(5, 'Space Ops', 129.00, 'space-ops.png', 'PS5', 'Sci-Fi'),
(6, 'Football Stars', 99.00, 'football-stars.png', 'Xbox Series X', 'Sportowe'),
(7, 'Shadow Realm', 119.00, 'shadow-realm.png', 'PC', 'RPG'),
(8, 'Legends of Valor', 139.00, 'legends-of-valor.png', 'PS5', 'RPG'),
(9, 'Neon Drift', 89.00, 'neon-drift.png', 'PC', 'Wyścigi');