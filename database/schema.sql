-- =====================================================================
-- Hachalu Hundessa School of Informatics and Electrical Engineering
-- Database schema (from docs/PROJECT.md, section 4.6)
--
-- How to use: phpMyAdmin -> Import -> choose this file -> Go.
-- Then (optional) import database/sample-data.sql for placeholder content.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS hhsiee_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hhsiee_db;

-- Admin accounts (passwords are stored as hashes, never plain text)
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Departments of the school. "slug" is the URL-friendly name,
-- e.g. department.php?slug=computer-science
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    head_name VARCHAR(100),
    image VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Staff members. If a department is deleted, its staff stay
-- but their department_id becomes NULL.
CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_id INT,
    full_name VARCHAR(100) NOT NULL,
    title VARCHAR(100),
    email VARCHAR(100),
    photo VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- News articles, written by an admin
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    title VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    image VARCHAR(255),
    published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
);

-- Events (upcoming and past are decided by comparing event_date with now)
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(150),
    event_date DATETIME NOT NULL,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
);

-- Messages sent by visitors through the contact form
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
