-- Tranquil Bay Seafoods - MySQL / phpMyAdmin Database Schema
-- Import this file via phpMyAdmin (http://localhost/phpmyadmin) or MySQL CLI.

CREATE DATABASE IF NOT EXISTS `tranquil_bay_seafoods`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `tranquil_bay_seafoods`;

-- 1. Products Table
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `name` VARCHAR(150) NOT NULL,
  `species` ENUM('Yellowfin Tuna', 'Swordfish') NOT NULL,
  `scientific_name` VARCHAR(150) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `grade` VARCHAR(100) NOT NULL,
  `storage_temp` VARCHAR(80) NOT NULL,
  `packaging` VARCHAR(150) NOT NULL,
  `origin` VARCHAR(150) NOT NULL,
  `short_description` TEXT NOT NULL,
  `description` TEXT NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Contact & Export Inquiries Table
CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(150) NOT NULL,
  `company_name` VARCHAR(150) DEFAULT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `country` VARCHAR(100) NOT NULL,
  `product_interest` VARCHAR(150) NOT NULL,
  `quantity_estimate` VARCHAR(100) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new', 'reviewed', 'replied') NOT NULL DEFAULT 'new',
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_inquiries_status` (`status`),
  INDEX `idx_inquiries_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Newsletter Subscribers Table (Footer Subscription)
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Customer Testimonials / Feedbacks Table
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(120) NOT NULL,
  `company_or_location` VARCHAR(150) DEFAULT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `feedback` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_testimonials_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimonials` (`customer_name`, `company_or_location`, `rating`, `feedback`) VALUES
('Kenji Takahashi', 'Tokyo Marine Imports, Japan', 5, 'The Yellowfin Tuna Loins arrived with exceptional ruby color and firm sashimi-grade texture. Cold-chain consistency from Sri Lanka was impeccable.'),
('Marco Bellini', 'Mediterranean Seafood Group, Italy', 5, 'Tranquil Bay Seafoods has been a reliable partner for Swordfish loins. Their family-run attention to detail shows in every shipment.'),
('Amina Al-Mansoor', 'Gulf Fresh Distributors, UAE', 5, 'Prompt communication from Sadeesh and consistent grading across our weekly air-freight tuna orders. Truly a trusted Sri Lankan exporter.');

-- 5. Home Page Hero Banner Images Table
CREATE TABLE IF NOT EXISTS `banner_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) DEFAULT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `banner_images` (`title`, `image_path`) VALUES
('Sri Lankan Fishing Trawler at Sunrise', 'assets/images/hero-ocean.jpg'),
('Fresh Sashimi-Grade Seafood on Ice', 'assets/images/about-ice.jpg'),
('Whole Yellowfin Tuna Export Grade', 'assets/images/product-tuna.jpg'),
('Deep-Water Indian Ocean Swordfish', 'assets/images/product-swordfish.jpg');

-- Seed Initial Export Product Range
INSERT INTO `products` (
  `slug`, `name`, `species`, `scientific_name`, `category`, `grade`,
  `storage_temp`, `packaging`, `origin`, `short_description`, `description`, `image_path`, `is_featured`
) VALUES
(
  'tuna-loins',
  'Tuna Loins',
  'Yellowfin Tuna',
  'Thunnus albacares',
  'Export Loins',
  'Sashimi & Export Grade A',
  '0°C to +2°C (Fresh) / -18°C (Frozen)',
  'Vacuum-packed food-grade poly bags in insulated EPS export cartons',
  'Daluwa, Trincomalee & Mullaitivu, Sri Lanka',
  'Precision-trimmed, boneless Yellowfin Tuna loins with deep ruby color and firm texture, ready for international sashimi and culinary markets.',
  'Sourced from Sri Lankan day-boat and multi-day vessels, our Yellowfin Tuna Loins are hand-cut under strict temperature-controlled conditions. Each loin is skinless, bloodline-trimmed, and vacuum-sealed to preserve peak freshness, natural flavor, and shelf life for global air-freight and sea-freight buyers.',
  'assets/images/about-ice.jpg',
  1
),
(
  'tuna-whole-fish',
  'Tuna Whole Fish',
  'Yellowfin Tuna',
  'Thunnus albacares',
  'Whole Fish',
  'Export Grade A (Gilled & Gutted)',
  '0°C to +2°C (Chilled on Ice)',
  'Heavy-duty insulated export boxes with gel ice / flake ice',
  'Daluwa, Trincomalee & Mullaitivu, Sri Lanka',
  'Whole Yellowfin Tuna harvested from deep Indian Ocean waters, gilled and gutted at sea or at landing for maximum cold-chain integrity.',
  'Our Whole Yellowfin Tuna is carefully selected by experienced coastal graders in Daluwa, Trincomalee, and Mullaitivu. Handled with zero-bruising techniques and rapid ice-slurry chilling immediately upon catch, every fish meets international export specifications for wholesale distributors and processors.',
  'assets/images/product-tuna.jpg',
  1
),
(
  'sword-fish-loins',
  'Sword Fish (Loins)',
  'Swordfish',
  'Xiphias gladius',
  'Export Loins',
  'Prime Export Grade',
  '0°C to +2°C (Fresh) / -18°C (Frozen)',
  'Individually vacuum-sealed in insulated export cartons',
  'Trincomalee & Mullaitivu Deep Waters, Sri Lanka',
  'Thick, meaty Swordfish loins prized for their mild, slightly sweet flavor and firm steak-like texture.',
  'Tranquil Bay Seafoods supplies center-cut Swordfish Loins processed from sustainably caught Indian Ocean Xiphias gladius. Trimmed to buyer specifications (skin-on or skinless, boneless quarters), our Swordfish loins are ideal for international seafood importers, fine-dining suppliers, and retail programs.',
  'assets/images/about-ice.jpg',
  1
),
(
  'sword-whole-fish',
  'Sword Whole Fish',
  'Swordfish',
  'Xiphias gladius',
  'Whole Fish',
  'Export Grade A (Headed & Gutted / Whole)',
  '0°C to +2°C (Chilled)',
  'Custom export-grade insulated fish boxes',
  'Trincomalee & Mullaitivu Deep Waters, Sri Lanka',
  'Whole and headed-and-gutted Sri Lankan Swordfish prepared to international buyer tolerances with full catch traceability.',
  'Caught in the deep offshore waters of Sri Lanka, our Whole Swordfish undergoes immediate on-board chilling and rigorous dockside inspection. Backed by over seven decades of family seafood expertise since 1950, we deliver consistent sizing, firm flesh quality, and reliable export logistics.',
  'assets/images/product-swordfish.jpg',
  1
)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `short_description` = VALUES(`short_description`),
  `description` = VALUES(`description`),
  `image_path` = VALUES(`image_path`);
