-- RentGeniux — Lead Enquiries Database Schema
CREATE DATABASE IF NOT EXISTS `rentgeniux`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `rentgeniux`;

CREATE TABLE IF NOT EXISTS `lead_enquiries` (
  `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`           VARCHAR(150) NOT NULL,
  `phone`          VARCHAR(30)  NOT NULL,
  `email`          VARCHAR(190) NOT NULL,
  `message`        TEXT         NOT NULL,
  `email_verified` TINYINT(1)   NOT NULL DEFAULT 1,
  `ip_address`     VARCHAR(45)  DEFAULT NULL,
  `user_agent`     VARCHAR(255) DEFAULT NULL,
  `created_at`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_lead_email` (`email`),
  INDEX `idx_lead_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
