CREATE DATABASE IF NOT EXISTS unishare
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE unishare;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  university VARCHAR(150) NOT NULL,
  department VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  remember_selector VARCHAR(32) DEFAULT NULL,
  remember_hash VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS listings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  owner_id INT UNSIGNED NOT NULL,
  title VARCHAR(160) NOT NULL,
  category VARCHAR(60) NOT NULL,
  type ENUM('Donate','Rent','Sell') NOT NULL,
  condition_state ENUM('New','Like New','Used') NOT NULL DEFAULT 'Used',
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  rental_rate DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  rental_unit ENUM('day','week','semester') NOT NULL DEFAULT 'day',
  deposit DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  availability ENUM('Available','Unavailable','Sold') NOT NULL DEFAULT 'Available',
  emoji VARCHAR(16) NOT NULL DEFAULT '📦',
  description TEXT NOT NULL,
  contact_phone VARCHAR(40) NOT NULL DEFAULT '',
  contact_teams VARCHAR(120) NOT NULL DEFAULT '',
  date_posted DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_owner (owner_id),
  CONSTRAINT fk_listings_owner FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
