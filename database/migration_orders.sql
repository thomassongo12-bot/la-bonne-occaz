-- Migration : table orders (commandes rapides depuis les cartes véhicules)
-- À exécuter sur phpMyAdmin ou hPanel Hostinger

CREATE TABLE IF NOT EXISTS `orders` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `vehicle_id`  INT UNSIGNED NOT NULL,
    `first_name`  VARCHAR(80)  NOT NULL,
    `last_name`   VARCHAR(80)  NOT NULL,
    `email`       VARCHAR(150) NOT NULL,
    `phone`       VARCHAR(25)  NOT NULL,
    `message`     TEXT         NULL,
    `status`      ENUM('new','processing','confirmed','cancelled','completed') NOT NULL DEFAULT 'new',
    `admin_note`  TEXT         NULL,
    `ip_address`  VARCHAR(45)  NULL,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_order_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
