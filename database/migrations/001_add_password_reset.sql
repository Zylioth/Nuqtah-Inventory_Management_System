-- Migration 001: columns used by the forgot-password / reset-password flow.
--
-- actions/forgot_password.php and actions/reset_password.php read and write
-- users.password_reset_code and users.password_reset_expires. Fresh installs
-- get them from database/schema.sql; run this only on an existing database.

ALTER TABLE `users`
    ADD COLUMN `password_reset_code` varchar(6) DEFAULT NULL AFTER `activation_token`,
    ADD COLUMN `password_reset_expires` datetime DEFAULT NULL AFTER `password_reset_code`;
