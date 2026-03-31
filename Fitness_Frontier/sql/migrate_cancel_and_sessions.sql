-- Run once on existing databases (phpMyAdmin or mysql CLI).
-- Adds cancel tracking and supports session countdown + admin visibility.

USE fitness_frontier;

ALTER TABLE user_memberships
  ADD COLUMN cancelled_at DATETIME NULL DEFAULT NULL AFTER paid_at,
  ADD COLUMN days_used_at_cancel SMALLINT UNSIGNED NULL DEFAULT NULL AFTER cancelled_at;

ALTER TABLE user_coaching_orders
  ADD COLUMN cancelled_at DATETIME NULL DEFAULT NULL AFTER paid_at,
  ADD COLUMN sessions_used_at_cancel SMALLINT UNSIGNED NULL DEFAULT NULL AFTER cancelled_at,
  ADD COLUMN days_used_at_cancel SMALLINT UNSIGNED NULL DEFAULT NULL AFTER sessions_used_at_cancel;
