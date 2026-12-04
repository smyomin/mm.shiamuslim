SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS cities (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name_en VARCHAR(100) NOT NULL,
  name_my VARCHAR(100) NOT NULL DEFAULT '',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY uq_city_en (name_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO cities (name_en, name_my, sort_order) VALUES
  ('Yangon', 'ရန်ကုန်', 1),
  ('Mandalay', 'မန္တလေး', 2),
  ('Mawlamyine', 'မော်လမြိုင်', 3),
  ('Naypyidaw', 'နေပြည်တော်', 4),
  ('Myitkyina', 'မြစ်ကြီးနား', 5),
  ('Bago', 'ပဲခူး', 6),
  ('Taunggyi', 'တောင်ကြီး', 7),
  ('Pyay', 'ပြည်', 8),
  ('Thandwe', 'သံတွဲ', 9);