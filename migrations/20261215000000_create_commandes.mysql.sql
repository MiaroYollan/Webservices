-- Shared orders table for web pages and API v1/v2.
CREATE TABLE IF NOT EXISTS `commandes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `client` VARCHAR(255) NOT NULL,
    `montant` INT UNSIGNED NOT NULL,
    `statut` VARCHAR(32) NOT NULL DEFAULT 'en_attente',
    `date_cmd` DATE NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `commandes` (`client`, `montant`, `statut`, `date_cmd`)
SELECT 'Rakoto', 15000, 'en_attente', '2026-12-15'
WHERE NOT EXISTS (SELECT 1 FROM `commandes`);
