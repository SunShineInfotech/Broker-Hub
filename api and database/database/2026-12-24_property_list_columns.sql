-- Adds the columns property.php saves but tbl_property is missing.
-- Run once in phpMyAdmin (SQL tab) on the live database.
ALTER TABLE `tbl_property`
  ADD COLUMN IF NOT EXISTS `amenity_ids`          TEXT NULL DEFAULT NULL COMMENT 'Comma separated amenity IDs',
  ADD COLUMN IF NOT EXISTS `preferred_tenant_ids` TEXT NULL DEFAULT NULL COMMENT 'Comma separated preferred tenant IDs',
  ADD COLUMN IF NOT EXISTS `image_files`          TEXT NULL DEFAULT NULL COMMENT 'Comma separated image file names';
