CREATE DATABASE IF NOT EXISTS `shortener` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `shortener`;

CREATE TABLE IF NOT EXISTS `short_urls` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(12) NOT NULL UNIQUE,
    `original_url` TEXT NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY (`code`)
);
