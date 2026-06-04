-- Author SEO columns — run in phpMyAdmin or MySQL CLI
-- Change database name if different from blogs/.env (MYSQL_DB)

USE `aeblogs`;

ALTER TABLE `authors` ADD COLUMN `meta_title` varchar(255) DEFAULT NULL AFTER `profile_image`;
ALTER TABLE `authors` ADD COLUMN `meta_description` varchar(500) DEFAULT NULL AFTER `meta_title`;
ALTER TABLE `authors` ADD COLUMN `og_image` varchar(500) DEFAULT NULL AFTER `meta_description`;
ALTER TABLE `authors` ADD COLUMN `schema_markup` text DEFAULT NULL AFTER `og_image`;

-- Note: Skip any line that errors with "Duplicate column name" if columns already exist.
-- The app also auto-adds these columns on first page load via blogs/config/database.php
