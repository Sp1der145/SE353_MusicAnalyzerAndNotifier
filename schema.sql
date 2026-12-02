-- Music Analyzer and Notifier database
-- Run once in phpMyAdmin (SQL tab) or: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS maan
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE maan;

CREATE TABLE IF NOT EXISTS users (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(254) NOT NULL,
    frequency  ENUM('daily', 'weekly', 'monthly') NOT NULL DEFAULT 'weekly',
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_email (email)
);

-- One-time sign-in links emailed to users (see signin.php / verify.php).
CREATE TABLE IF NOT EXISTS login_tokens (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    token_hash CHAR(64)     NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME     NOT NULL,
    used_at    DATETIME     NULL,
    UNIQUE KEY uq_login_tokens_hash (token_hash),
    KEY idx_login_tokens_user (user_id),
    CONSTRAINT fk_login_tokens_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);
