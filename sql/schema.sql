-- ============================================================
-- User Management System — Database Schema
-- ============================================================
-- Requirements:
--   roles:  id, role_name  (Admin, Moderator, User)
--   users:  id, username, email, password, role_id, status, created_at
--   password_resets: token storage for forgot-password flow
-- ============================================================

CREATE DATABASE IF NOT EXISTS user_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE user_management;

-- ---------------------------------------------------------
-- Roles
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS roles (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (role_name) VALUES
    ('Admin'),
    ('Moderator'),
    ('User');

-- ---------------------------------------------------------
-- Users
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role_id    INT          NOT NULL DEFAULT 3,
    status     ENUM('active', 'banned') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Password Reset Tokens
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS password_resets (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(100) NOT NULL,
    token      VARCHAR(64)  NOT NULL UNIQUE,
    expires_at DATETIME     NOT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (email) REFERENCES users(email) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index for quick token lookups
CREATE INDEX idx_token ON password_resets(token);
