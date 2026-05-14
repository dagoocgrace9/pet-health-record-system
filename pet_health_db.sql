-- ============================================
-- Pet Health Record System - Database Setup
-- ============================================
-- HOW TO RUN:
--   1. Open MySQL Workbench or phpMyAdmin
--   2. Run this entire file
--   3. It will DROP and recreate all tables cleanly
-- ============================================

CREATE DATABASE IF NOT EXISTS pet_health_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pet_health_db;

-- Drop tables in reverse FK order (child first, then parent)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS health_records;
DROP TABLE IF EXISTS pets;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ---- Table: users ----
CREATE TABLE users (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  full_name    VARCHAR(100) NOT NULL,
  email        VARCHAR(100) NOT NULL UNIQUE,
  password     VARCHAR(255) NOT NULL,
  role         ENUM('admin', 'user') DEFAULT 'user',
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---- Table: pets ----
CREATE TABLE pets (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  name         VARCHAR(100) NOT NULL,
  species      VARCHAR(50)  NOT NULL,
  breed        VARCHAR(100),
  age          INT,
  gender       ENUM('Male', 'Female'),
  owner_name   VARCHAR(100) NOT NULL,
  owner_phone  VARCHAR(20),
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---- Table: health_records ----
CREATE TABLE health_records (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  pet_id       INT NOT NULL,
  record_type  ENUM('Vet Visit', 'Vaccination', 'Deworming', 'Other') NOT NULL,
  record_date  DATE NOT NULL,
  description  TEXT,
  vet_name     VARCHAR(100),
  next_due     DATE,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE
);

-- ============================================
-- SAMPLE DATA
-- Password for all accounts: password
-- ============================================

INSERT INTO users (full_name, email, password, role) VALUES
('Admin',          'admin@pethealth.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Juan Dela Cruz', 'juan@email.com',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO pets (user_id, name, species, breed, age, gender, owner_name, owner_phone) VALUES
(2, 'Choco',  'Dog', 'Aspin',        3, 'Male',   'Juan Dela Cruz', '09171234567'),
(2, 'Miming', 'Cat', 'Persian Mix',  2, 'Female', 'Juan Dela Cruz', '09171234567');

INSERT INTO health_records (pet_id, record_type, record_date, description, vet_name, next_due) VALUES
(1, 'Vaccination', '2025-01-10', 'Anti-rabies vaccine administered.', 'Dr. Reyes', '2026-01-10'),
(1, 'Deworming',   '2025-03-15', 'Deworming tablet given.',           'Dr. Reyes', '2025-06-15'),
(2, 'Vet Visit',   '2025-04-20', 'Routine checkup. Healthy weight.',  'Dr. Cruz',  NULL);

-- ============================================
-- Done! Login at http://localhost/pet_health/
-- admin@pethealth.com / password
-- juan@email.com      / password
-- ============================================
