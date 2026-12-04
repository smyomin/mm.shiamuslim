ALTER TABLE masjids ADD COLUMN city_id INT UNSIGNED NULL AFTER township_my;
UPDATE masjids m JOIN cities c ON c.name_en = m.city_en SET m.city_id = c.id;
ALTER TABLE masjids
  DROP COLUMN city_en,
  DROP COLUMN city_my,
  ADD KEY idx_city (city_id),
  ADD CONSTRAINT fk_masjids_city FOREIGN KEY (city_id) REFERENCES cities(id);