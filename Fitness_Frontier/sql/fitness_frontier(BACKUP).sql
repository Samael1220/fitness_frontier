-- Fitness Frontier — full schema + seed data (single file)
-- Import via phpMyAdmin or: mysql -u root -p < sql/fitness_frontier.sql
--
-- Re-import drops application tables and recreates them (member/admin data is reset).
-- MySQL 5.7+ / MariaDB 10.2+

CREATE DATABASE IF NOT EXISTS fitness_frontier
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE fitness_frontier;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS user_coaching_orders;
DROP TABLE IF EXISTS user_memberships;
DROP TABLE IF EXISTS coach_packages;
DROP TABLE IF EXISTS coaches;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS membership_plans;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- Membership tiers (matches public landing page)
-- ---------------------------------------------------------------------------
CREATE TABLE membership_plans (
  plan_id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name            VARCHAR(64) NOT NULL,
  duration_months TINYINT UNSIGNED NOT NULL,
  price_php       DECIMAL(10,2) NOT NULL,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO membership_plans (name, duration_months, price_php) VALUES
  ('3 Months', 3, 6000.00),
  ('6 Months', 6, 9000.00),
  ('12 Months', 12, 14000.00);

-- ---------------------------------------------------------------------------
-- Admin dashboard (password: fitness)
-- ---------------------------------------------------------------------------
CREATE TABLE admins (
  admin_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (email, password_hash) VALUES
  ('admin@fitness.com', '$2y$12$IhAWOkSXdVVFXPc38gqCB.IacCw2A97FUaR7N5KdFz3Wwa.bKAO3C');

-- ---------------------------------------------------------------------------
-- Trainers (photos: pictures/trainer1.jpg … trainer3.jpg)
-- ---------------------------------------------------------------------------
CREATE TABLE coaches (
  coach_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(120) NOT NULL,
  image_file    VARCHAR(120) NOT NULL,
  sort_order    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO coaches (coach_id, full_name, image_file, sort_order) VALUES
  (1, 'Rendon Labador', 'trainer1.jpg', 1),
  (2, 'Tina Taio', 'trainer2.jpg', 2),
  (3, 'Rodel Likado', 'trainer3.jpg', 3);

-- ---------------------------------------------------------------------------
-- Session packages: up to 3 per coach (same three tiers for each demo coach)
-- ---------------------------------------------------------------------------
CREATE TABLE coach_packages (
  package_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  coach_id      INT UNSIGNED NOT NULL,
  name          VARCHAR(64) NOT NULL,
  session_count SMALLINT UNSIGNED NOT NULL,
  price_php     DECIMAL(10,2) NOT NULL,
  sort_order    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cp_coach FOREIGN KEY (coach_id) REFERENCES coaches(coach_id) ON DELETE CASCADE,
  INDEX idx_cp_coach (coach_id)
);

INSERT INTO coach_packages (coach_id, name, session_count, price_php, sort_order) VALUES
  (1, 'Starter', 6, 5000.00, 1),
  (1, 'Regular', 11, 9000.00, 2),
  (1, 'Intensive', 18, 13000.00, 3),
  (2, 'Starter', 6, 5000.00, 1),
  (2, 'Regular', 11, 9000.00, 2),
  (2, 'Intensive', 18, 13000.00, 3),
  (3, 'Starter', 6, 5000.00, 1),
  (3, 'Regular', 11, 9000.00, 2),
  (3, 'Intensive', 18, 13000.00, 3);

-- ---------------------------------------------------------------------------
-- Members
-- ---------------------------------------------------------------------------
CREATE TABLE users (
  user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50) NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name     VARCHAR(120) NOT NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------------
-- Membership purchases
-- ---------------------------------------------------------------------------
CREATE TABLE user_memberships (
  membership_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id         INT UNSIGNED NOT NULL,
  plan_id         INT UNSIGNED NOT NULL,
  amount_paid     DECIMAL(10,2) NOT NULL,
  status          ENUM('pending_payment','active','expired','cancelled') NOT NULL DEFAULT 'pending_payment',
  start_date      DATE NULL,
  end_date        DATE NULL,
  payment_method  VARCHAR(32) DEFAULT 'credit_card',
  card_last_four      CHAR(4) NULL,
  paid_at             DATETIME NULL,
  cancelled_at        DATETIME NULL,
  days_used_at_cancel SMALLINT UNSIGNED NULL,
  created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_um_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  CONSTRAINT fk_um_plan FOREIGN KEY (plan_id) REFERENCES membership_plans(plan_id) ON DELETE RESTRICT,
  INDEX idx_user_status (user_id, status),
  INDEX idx_user_dates (user_id, end_date)
);

-- ---------------------------------------------------------------------------
-- Coaching purchases (coach → coach_packages → mock payment)
-- ---------------------------------------------------------------------------
CREATE TABLE user_coaching_orders (
  order_id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id            INT UNSIGNED NOT NULL,
  coach_id           INT UNSIGNED NOT NULL,
  package_id         INT UNSIGNED NOT NULL,
  amount_paid        DECIMAL(10,2) NOT NULL,
  status             ENUM('pending_payment','completed','cancelled') NOT NULL DEFAULT 'pending_payment',
  sessions_remaining SMALLINT UNSIGNED NULL,
  payment_method     VARCHAR(32) DEFAULT 'credit_card',
  card_last_four           CHAR(4) NULL,
  paid_at                  DATETIME NULL,
  cancelled_at             DATETIME NULL,
  sessions_used_at_cancel  SMALLINT UNSIGNED NULL,
  days_used_at_cancel      SMALLINT UNSIGNED NULL,
  created_at               TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_uco_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  CONSTRAINT fk_uco_coach FOREIGN KEY (coach_id) REFERENCES coaches(coach_id) ON DELETE RESTRICT,
  CONSTRAINT fk_uco_pkg FOREIGN KEY (package_id) REFERENCES coach_packages(package_id) ON DELETE RESTRICT,
  INDEX idx_uco_user_status (user_id, status)
);
