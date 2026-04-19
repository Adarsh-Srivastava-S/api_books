-- ============================================================
-- Laravel Books API – SQL Dump
-- Database: laravel_books_api
-- ============================================================

CREATE DATABASE IF NOT EXISTS `laravel_books_api`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `laravel_books_api`;

-- ─────────────────────────────────────────────
-- Table: users
-- ─────────────────────────────────────────────
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`           VARCHAR(255)    NOT NULL,
  `email`          VARCHAR(255)    NOT NULL,
  `password`       VARCHAR(255)    NOT NULL,
  `remember_token` VARCHAR(100)    DEFAULT NULL,
  `created_at`     TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`     TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `idx_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Demo user (password: password123)
INSERT INTO `users` (`name`, `email`, `password`, `created_at`, `updated_at`) VALUES
('Admin User', 'admin@example.com',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 NOW(), NOW());


-- ─────────────────────────────────────────────
-- Table: books
-- ─────────────────────────────────────────────
DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`          VARCHAR(255)    NOT NULL,
  `author`         VARCHAR(255)    NOT NULL,
  `cover_image`    VARCHAR(255)    DEFAULT NULL,
  `price`          DECIMAL(10,2)   NOT NULL,
  `published_date` DATE            NOT NULL,
  `_deleted`       TINYINT(1)      NOT NULL DEFAULT 0 COMMENT '0=active, 1=soft-deleted',
  `created_at`     TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`     TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_books_deleted`        (`_deleted`),
  KEY `idx_books_title_deleted`  (`title`, `_deleted`),
  KEY `idx_books_author_deleted` (`author`, `_deleted`),
  KEY `idx_books_published_date` (`published_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample books
INSERT INTO `books` (`title`, `author`, `price`, `published_date`, `_deleted`, `created_at`, `updated_at`) VALUES
('Clean Code',              'Robert C. Martin', 35.99, '2008-08-01', 0, NOW(), NOW()),
('The Pragmatic Programmer','Andrew Hunt',      42.50, '1999-10-20', 0, NOW(), NOW()),
('Design Patterns',         'Gang of Four',     55.00, '1994-11-10', 0, NOW(), NOW()),
('Laravel: Up & Running',   'Matt Stauffer',    49.99, '2019-03-05', 0, NOW(), NOW()),
('PHP Objects, Patterns',   'Matt Zandstra',    38.00, '2016-06-15', 0, NOW(), NOW());
