SET NAMES utf8mb4;

-- Draft directory entries from portal-directory-import.xlsx.
-- Every row is unpublished (is_published = 0). Safe to run again: existing names are skipped.

-- Remove the test entries used while building the Masjids page.
DELETE FROM masjids WHERE name_en LIKE 'SAMPLE %';

-- Masjids
INSERT INTO masjids (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, visible_to, is_published, sort_order)
SELECT 'Mogul Shia Mosque', '', 'Pabedan', '', (SELECT id FROM cities WHERE name_en = 'Yangon'), '91 30th Street, Yangon (between 29th and 30th Streets, Maha Bandula Road)', '', '', '', 'Historic Shia mosque in downtown Yangon with twin minarets.', NULL, NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM masjids WHERE name_en = 'Mogul Shia Mosque');

INSERT INTO masjids (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, visible_to, is_published, sort_order)
SELECT 'Punja Shia Mosque (Punja Masjid)', 'ပန်ဂျာရှီအာဗလီ', 'Kyauktada', '', (SELECT id FROM cities WHERE name_en = 'Yangon'), '108, 38th Street, Kyauktada Township, Yangon', '', '', '', NULL, NULL, NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM masjids WHERE name_en = 'Punja Shia Mosque (Punja Masjid)');

INSERT INTO masjids (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, visible_to, is_published, sort_order)
SELECT 'Shia Mosque (Chanayethazan)', '', 'Chanayethazan', '', (SELECT id FROM cities WHERE name_en = 'Mandalay'), '', '', '', '', NULL, NULL, NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM masjids WHERE name_en = 'Shia Mosque (Chanayethazan)');

INSERT INTO masjids (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, visible_to, is_published, sort_order)
SELECT 'Shia Mosque (Amarapura)', '', 'Amarapura', '', (SELECT id FROM cities WHERE name_en = 'Mandalay'), '', '', '', '', NULL, NULL, NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM masjids WHERE name_en = 'Shia Mosque (Amarapura)');

INSERT INTO masjids (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, visible_to, is_published, sort_order)
SELECT 'Magoul (Moghul) Shia Masjid', '', '', '', (SELECT id FROM cities WHERE name_en = 'Mawlamyine'), '', '', '', '', NULL, NULL, 'Also appears as ''Mago Mosque''.', NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM masjids WHERE name_en = 'Magoul (Moghul) Shia Masjid');

INSERT INTO masjids (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, visible_to, is_published, sort_order)
SELECT 'Magoul Shia Masjid (Pyay)', '', '', '', (SELECT id FROM cities WHERE name_en = 'Pyay'), '', '', '', '', NULL, NULL, NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM masjids WHERE name_en = 'Magoul Shia Masjid (Pyay)');

INSERT INTO masjids (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, visible_to, is_published, sort_order)
SELECT 'Shia Mosque (Thandwe)', '', '', '', (SELECT id FROM cities WHERE name_en = 'Thandwe'), '63 Bo Gyoke Street, Thandwe, Rakhine State', '', '', '', NULL, NULL, NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM masjids WHERE name_en = 'Shia Mosque (Thandwe)');

-- Imam Bargahs
INSERT INTO imam_bargahs (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, type, programmes_en, programmes_my, visible_to, is_published, sort_order)
SELECT 'Kashane Imam Baragah', '', '', '', (SELECT id FROM cities WHERE name_en = 'Yangon'), 'Ba Soon Pat Street, Yangon', '', '', '', NULL, NULL, NULL, NULL, 'imam_bargah', NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM imam_bargahs WHERE name_en = 'Kashane Imam Baragah');

INSERT INTO imam_bargahs (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, programmes_en, programmes_my, visible_to, is_published, sort_order)
SELECT 'Dawntike', 'ဒေါင်းတိုက်', 'Chanayethazan', '', (SELECT id FROM cities WHERE name_en = 'Mandalay'), '83rd Street, near 25th Street, Chanayethazan Township, Mandalay', '', '', '', NULL, NULL, NULL, NULL, NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM imam_bargahs WHERE name_en = 'Dawntike');

INSERT INTO imam_bargahs (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, type, programmes_en, programmes_my, visible_to, is_published, sort_order)
SELECT 'Shiah Imambaraa', 'ရှီအာအေမာမ်ဘာရာဝတ်ပြုကျောင်း', '', '', (SELECT id FROM cities WHERE name_en = 'Taunggyi'), '343, Sao San Tun Road, Taunggyi', '', '', '', NULL, NULL, NULL, NULL, 'imam_bargah', NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM imam_bargahs WHERE name_en = 'Shiah Imambaraa');

INSERT INTO imam_bargahs (name_en, name_my, township_en, township_my, city_id, address_en, address_my, phone, map_url, description_en, description_my, notes_en, notes_my, type, programmes_en, programmes_my, visible_to, is_published, sort_order)
SELECT 'Shia Imambaragah (Pyay)', '', '', '', (SELECT id FROM cities WHERE name_en = 'Pyay'), 'Sitke Street, Pyay, Bago Region', '', '', '', NULL, NULL, NULL, NULL, 'imam_bargah', NULL, NULL, 'everyone', 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM imam_bargahs WHERE name_en = 'Shia Imambaragah (Pyay)');
