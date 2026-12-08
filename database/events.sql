CREATE TABLE IF NOT EXISTS event_series (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  masjid_id INT UNSIGNED NULL,
  bargah_id INT UNSIGNED NULL,
  title_en VARCHAR(150) NOT NULL,
  title_my VARCHAR(150) NOT NULL DEFAULT '',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_series_masjid FOREIGN KEY (masjid_id) REFERENCES masjids(id),
  CONSTRAINT fk_series_bargah FOREIGN KEY (bargah_id) REFERENCES imam_bargahs(id),
  CONSTRAINT chk_series_venue CHECK ((masjid_id IS NOT NULL) + (bargah_id IS NOT NULL) = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS events (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  masjid_id INT UNSIGNED NULL,
  bargah_id INT UNSIGNED NULL,
  series_id INT UNSIGNED NULL,
  repeat_type ENUM('none','weekly') NOT NULL DEFAULT 'none',
  category ENUM('prayer','majlis','dua','lecture','youth','other') NOT NULL DEFAULT 'other',
  title_en VARCHAR(150) NOT NULL,
  title_my VARCHAR(150) NOT NULL DEFAULT '',
  speaker_en VARCHAR(150) NOT NULL DEFAULT '',
  speaker_my VARCHAR(150) NOT NULL DEFAULT '',
  description_en TEXT NULL,
  description_my TEXT NULL,
  starts_on DATE NOT NULL,
  ends_on DATE NULL,
  start_time TIME NOT NULL,
  end_time TIME NULL,
  visible_to ENUM('everyone','members') NOT NULL DEFAULT 'everyone',
  is_published TINYINT(1) NOT NULL DEFAULT 1,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_when (is_published, visible_to, starts_on),
  KEY idx_masjid (masjid_id),
  KEY idx_bargah (bargah_id),
  KEY idx_series (series_id),
  CONSTRAINT fk_event_masjid FOREIGN KEY (masjid_id) REFERENCES masjids(id),
  CONSTRAINT fk_event_bargah FOREIGN KEY (bargah_id) REFERENCES imam_bargahs(id),
  CONSTRAINT fk_event_series FOREIGN KEY (series_id) REFERENCES event_series(id),
  CONSTRAINT chk_event_venue CHECK ((masjid_id IS NOT NULL) + (bargah_id IS NOT NULL) = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS event_skips (
  event_id INT UNSIGNED NOT NULL,
  skip_date DATE NOT NULL,
  PRIMARY KEY (event_id, skip_date),
  CONSTRAINT fk_skip_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_log (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NULL,
  action VARCHAR(60) NOT NULL,
  detail VARCHAR(255) NOT NULL DEFAULT '',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_log_time (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;