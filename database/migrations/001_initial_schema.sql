-- ============================================================
-- Boards Management API – Initial Schema
-- Run with: mysql -u root -p boards_management < database/migrations/001_initial_schema.sql
-- ============================================================

CREATE TABLE IF NOT EXISTS `boards` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `model_name`  VARCHAR(100)    NOT NULL,
    `type`        ENUM('SHORTBOARD', 'LONGBOARD', 'FISH')  NOT NULL,
    `length_cm`   INT           NOT NULL,
    `price`       FLOAT         NOT NULL,
    `stock`       INT           NOT NULL,
    `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
