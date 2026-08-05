-- ======================================================
-- ContactFlow Database Schema
-- 
-- This schema defines the complete database structure
-- for the contact management system including all
-- tables, relationships, and indexes.
-- ======================================================

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS `contactflow_db`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `contactflow_db`;

-- ======================================================
-- Table: users
-- Stores all registered user accounts
-- ======================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ======================================================
-- Table: contacts
-- Stores all contact entries for each user
-- ======================================================
DROP TABLE IF EXISTS `contacts`;
CREATE TABLE `contacts` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) NOT NULL,
    `first_name` VARCHAR(50) NOT NULL,
    `last_name` VARCHAR(50) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `birthday` DATE DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_phone` (`phone`),
    INDEX `idx_email` (`email`),
    INDEX `idx_birthday` (`birthday`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ======================================================
-- Table: groups
-- Stores contact groups/categories
-- ======================================================
DROP TABLE IF EXISTS `groups`;
CREATE TABLE `groups` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) NOT NULL,
    `name` VARCHAR(50) NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_user_group` (`user_id`, `name`),
    INDEX `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ======================================================
-- Table: contact_group (Pivot Table)
-- Many-to-many relationship between contacts and groups
-- ======================================================
DROP TABLE IF EXISTS `contact_group`;
CREATE TABLE `contact_group` (
    `contact_id` INT(11) NOT NULL,
    `group_id` INT(11) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`contact_id`, `group_id`),
    FOREIGN KEY (`contact_id`) REFERENCES `contacts`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`group_id`) REFERENCES `groups`(`id`) ON DELETE CASCADE,
    INDEX `idx_group_id` (`group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ======================================================
-- Sample Data (Optional - for testing purposes only)
-- ======================================================
-- Insert a test user
INSERT INTO `users` (`username`, `email`, `password`, `full_name`) VALUES
('johndoe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe');

-- Insert sample groups for test user
INSERT INTO `groups` (`user_id`, `name`, `description`) VALUES
(1, 'Family', 'Close family members'),
(1, 'Work', 'Professional colleagues'),
(1, 'Friends', 'Personal friends');

-- Insert sample contacts for test user
INSERT INTO `contacts` (`user_id`, `first_name`, `last_name`, `phone`, `email`, `address`, `birthday`) VALUES
(1, 'Jane', 'Smith', '+1234567890', 'jane@example.com', '123 Main St, City', '1990-05-15'),
(1, 'Mike', 'Johnson', '+0987654321', 'mike@example.com', '456 Oak Ave, Town', '1985-08-22');

-- Assign contacts to groups
INSERT INTO `contact_group` (`contact_id`, `group_id`) VALUES
(1, 1), -- Jane Smith -> Family
(1, 3), -- Jane Smith -> Friends
(2, 2); -- Mike Johnson -> Work