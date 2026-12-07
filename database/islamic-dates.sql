SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS islamic_dates (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  hijri_month TINYINT UNSIGNED NOT NULL,
  hijri_day TINYINT UNSIGNED NOT NULL,
  title_en VARCHAR(150) NOT NULL,
  title_my VARCHAR(150) NOT NULL DEFAULT '',
  kind ENUM('joy','mourning','other') NOT NULL DEFAULT 'other',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY uq_date_title (hijri_month, hijri_day, title_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DRAFT: to be checked by the community committee before relying on it.
INSERT IGNORE INTO islamic_dates (hijri_month, hijri_day, title_en, kind) VALUES
  (1, 1, 'Islamic New Year', 'other'),
  (1, 10, 'Ashura: martyrdom of Imam Husayn', 'mourning'),
  (2, 20, 'Arbaeen of Imam Husayn', 'mourning'),
  (2, 28, 'Demise of the Holy Prophet and martyrdom of Imam Hasan', 'mourning'),
  (3, 17, 'Birth of the Holy Prophet and Imam Jafar al-Sadiq', 'joy'),
  (6, 20, 'Birth of Sayyida Fatima al-Zahra', 'joy'),
  (7, 13, 'Birth of Imam Ali', 'joy'),
  (7, 27, 'Beginning of the Prophetic mission (Mab''ath)', 'joy'),
  (8, 3, 'Birth of Imam Husayn', 'joy'),
  (8, 15, 'Birth of Imam al-Mahdi', 'joy'),
  (9, 1, 'Beginning of Ramadan', 'other'),
  (9, 15, 'Birth of Imam Hasan', 'joy'),
  (9, 19, 'Imam Ali is struck in the mosque of Kufa', 'mourning'),
  (9, 21, 'Martyrdom of Imam Ali', 'mourning'),
  (10, 1, 'Eid al-Fitr', 'joy'),
  (11, 11, 'Birth of Imam Reza', 'joy'),
  (12, 10, 'Eid al-Adha', 'joy'),
  (12, 18, 'Eid al-Ghadir', 'joy');