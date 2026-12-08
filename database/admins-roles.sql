ALTER TABLE admins
  ADD COLUMN role ENUM('master','venue') NOT NULL DEFAULT 'master' AFTER password_hash,
  ADD COLUMN masjid_id INT UNSIGNED NULL AFTER role,
  ADD COLUMN bargah_id INT UNSIGNED NULL AFTER masjid_id,
  ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER bargah_id,
  ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER is_active,
  ADD CONSTRAINT fk_admin_masjid FOREIGN KEY (masjid_id) REFERENCES masjids(id),
  ADD CONSTRAINT fk_admin_bargah FOREIGN KEY (bargah_id) REFERENCES imam_bargahs(id),
  ADD CONSTRAINT chk_admin_venue CHECK (role = 'master' OR ((masjid_id IS NOT NULL) + (bargah_id IS NOT NULL) = 1));