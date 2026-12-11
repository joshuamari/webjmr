-- Migration: Add KHI Indirect on user-created projects
-- Date: 2026-12-09
-- Database: webjmrdb
--
-- projectstable.fldKHIIndirect
--   0 = KHI Direct (default for every existing user project)
--   1 = KHI Indirect
--
-- fldDirect stays unchanged. 0 is still a seeded KDT Indirect project.
-- Paste this once in phpMyAdmin. A second run reports that the column already exists.

ALTER TABLE `projectstable`
ADD COLUMN `fldKHIIndirect` TINYINT(1) NOT NULL DEFAULT 0
AFTER `fldDirect`;
