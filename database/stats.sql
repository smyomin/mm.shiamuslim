CREATE TABLE IF NOT EXISTS stats_daily (
  day DATE NOT NULL,
  path VARCHAR(120) NOT NULL,
  lang CHAR(2) NOT NULL,
  device VARCHAR(10) NOT NULL,
  views INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (day, path, lang, device)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stats_visitors (
  day DATE NOT NULL,
  visitor_hash CHAR(64) NOT NULL,
  PRIMARY KEY (day, visitor_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;